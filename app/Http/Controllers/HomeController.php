<?php

namespace App\Http\Controllers;

use App\Models\CardPack;
use App\Models\Template;
use App\Models\UserSpreadPreference;
use App\Services\AppSettings;
use App\Services\CardDrawProfileService;
use App\Services\CreditService;
use App\Services\FeatureAccessService;
use App\Services\GameConfigService;
use App\Services\ProvisionalUserService;
use App\Support\CardPackCatalog;
use App\Support\FeatureCatalog;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class HomeController extends Controller
{
    public function landing(AppSettings $settings): View
    {
        $template = Template::query()
            ->where('is_active', true)
            ->first();

        $landingView = $template ? "templates.{$template->slug}.landing" : null;
        if ($landingView && view()->exists($landingView)) {
            return view($landingView, [
                'template' => $template,
                'assetBase' => asset("templates/{$template->slug}"),
                'registrationEnabled' => $settings->registrationEnabled(),
                'authOpen' => false,
                'authStartTab' => 'login',
            ]);
        }

        return view('welcome');
    }

    public function __invoke(Request $request, CardDrawProfileService $drawProfile, AppSettings $settings, GameConfigService $games): View|RedirectResponse
    {
        if ($request->boolean('spread')) {
            $packs = [];
            foreach (CardPack::FIGURE_TYPES as $type) {
                $slug = trim((string) $request->input('pack_'.$type, ''));
                if ($slug !== '') {
                    $packs[$type] = $slug;
                }
            }
            $selection = [
                'game' => $request->integer('game') ?: null,
                'packs' => $packs,
                'back' => $request->integer('back') ?: null,
            ];
            if ($request->user() !== null) {
                UserSpreadPreference::remember($request->user(), $selection);
            }
            session(['spread' => $selection]);

            return redirect()->route('home');
        }

        if ($request->boolean('draw') && ! $request->attributes->get('real_admin')) {
            return redirect()->route('home');
        }

        $template = Template::query()
            ->where('is_active', true)
            ->first();

        $homeView = $template ? "templates.{$template->slug}.home" : null;
        $hasDeck = is_string($homeView) && view()->exists($homeView);
        $previewingGuest = (bool) $request->attributes->get('real_admin');

        if ($request->user() === null && ! $previewingGuest) {
            if ($settings->registrationEnabled() && $hasDeck) {
                app(ProvisionalUserService::class)->begin($request);
            } else {
                return $this->landing($settings);
            }
        }

        if ($hasDeck) {
            $selection = UserSpreadPreference::selectionFor($request->user());
            $user = auth()->user();
            if ($user?->isAdmin()) {
                app(CreditService::class)->grantDailyLoginBonus($user);
                $user->refresh();
            }
            $snapshot = app(FeatureAccessService::class)->snapshot($user);

            return view("templates.{$template->slug}.home", [
                'template' => $template,
                'assetBase' => asset("templates/{$template->slug}"),
                'drawProfile' => $drawProfile->forNow(),
                'gameConfig' => $games->homepage(app()->getLocale(), $selection),
                'packBase' => asset(CardPackCatalog::publicPrefix()),
                'minQuestionChars' => $settings->minQuestionChars(),
                'llmEnabled' => $settings->llmEnabled(),
                'registrationEnabled' => $settings->registrationEnabled(),
                'featureAccess' => $snapshot,
                'canOpenCredits' => $settings->paidFeaturesEnabled()
                    && (bool) ($snapshot[FeatureCatalog::CREDITS_PAGE]['allowed'] ?? false),
                'canOpenAccount' => (bool) ($snapshot[FeatureCatalog::ACCOUNT]['allowed'] ?? false),
                'canViewHistory' => (bool) ($snapshot[FeatureCatalog::HISTORY]['allowed'] ?? false),
            ]);
        }

        return view('welcome');
    }
}
