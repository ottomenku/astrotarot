<?php

namespace App\Services;

use App\Enums\Role;
use App\Models\User;
use App\Models\VisitorPageView;
use App\Support\VisitorAgent;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Cookie;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Str;
use Symfony\Component\HttpFoundation\Response;
use Throwable;

class VisitorLogger
{
    public function __construct(private readonly VisitorAgent $agent) {}

    public function record(Request $request): ?VisitorPageView
    {
        try {
            $visitId = $this->visitId($request);
            $actor = $this->actor($request);
            $agent = $this->agent->inspect($request->userAgent());
            $previous = VisitorPageView::query()
                ->where('visit_id', $visitId)
                ->latest('id')
                ->first();

            if ($previous !== null && $previous->left_at === null) {
                $previous->forceFill(['left_at' => now()])->save();
            }

            $place = $this->placeFromHeaders($request);
            $path = '/'.ltrim($request->path(), '/');
            if ($path !== '/') {
                $path = rtrim($path, '/') ?: '/';
            }

            $view = VisitorPageView::query()->create([
                'visit_id' => $visitId,
                'user_id' => $actor?->id,
                'email' => $actor?->isProvisional() ? $actor->name : $actor?->email,
                'plan' => $this->plan($actor),
                'ip' => $this->clip($request->ip(), 45),
                'country' => $place['country'],
                'region' => $place['region'],
                'city' => $place['city'],
                'is_bot' => $agent['is_bot'],
                'bot_name' => $agent['bot_name'],
                'url' => $this->clip($request->fullUrl(), 1000) ?? $path,
                'path' => $this->clip($path, 500) ?? '/',
                'referrer' => $this->externalReferrer($request),
                'from_path' => $previous?->path,
                'arrived_at' => now(),
                'browser' => $agent['browser'],
                'browser_version' => $agent['browser_version'],
                'os' => $agent['os'],
                'os_version' => $agent['os_version'],
                'locale' => $this->clip(app()->getLocale(), 5),
                'user_agent' => $agent['user_agent'],
            ]);

            if ($place['country'] === null && ! $agent['is_bot']) {
                $this->lookupPlaceLater($view);
            }

            return $view;
        } catch (Throwable $e) {
            report($e);

            return null;
        }
    }

    public function shouldLog(Request $request, Response $response): bool
    {
        if (! $request->isMethod('GET') || $request->ajax() || $request->expectsJson()) {
            return false;
        }

        $purpose = strtolower((string) $request->headers->get('Purpose', $request->headers->get('Sec-Purpose', '')));
        if (str_contains($purpose, 'prefetch')) {
            return false;
        }

        $path = $request->path();
        if (
            $path === 'up'
            || $path === 'visitor-pulse'
            || str_starts_with($path, 'admin')
            || preg_match('/\.(?:css|js|map|png|jpe?g|gif|webp|svg|ico|woff2?|ttf|txt|xml)$/i', $path) === 1
        ) {
            return false;
        }

        $status = $response->getStatusCode();
        if ($status !== 200 && $status !== 404) {
            return false;
        }

        $type = (string) $response->headers->get('Content-Type', '');

        return $type === '' || str_contains($type, 'text/html');
    }

    private function visitId(Request $request): string
    {
        $current = (string) $request->cookie('visitor_visit', '');
        $visitId = Str::isUuid($current) ? $current : (string) Str::uuid();
        Cookie::queue(cookie('visitor_visit', $visitId, 60 * 6));

        return $visitId;
    }

    private function actor(Request $request): ?User
    {
        $real = $request->attributes->get('real_admin');
        if ($real instanceof User) {
            return $real;
        }

        $user = $request->user();
        if (! $user instanceof User) {
            return null;
        }

        if (! empty($user->isViewAsPreview)) {
            $fresh = User::query()->find($user->getAuthIdentifier());

            return $fresh instanceof User ? $fresh : null;
        }

        return $user;
    }

    private function plan(?User $user): string
    {
        if (! $user instanceof User) {
            return 'noname';
        }

        if ($user->role === Role::Admin) {
            return 'admin';
        }

        if ($user->isProvisional()) {
            return 'provisional';
        }

        return match ($user->planKey()) {
            CreditService::PLAN_PREMIUM => 'pro',
            CreditService::PLAN_EXPERT => 'expert',
            default => 'base',
        };
    }

    /**
     * @return array{country: ?string, region: ?string, city: ?string}
     */
    private function placeFromHeaders(Request $request): array
    {
        $country = trim((string) $request->headers->get('CF-IPCountry', ''));
        if ($country === '' || strtoupper($country) === 'XX') {
            $country = '';
        }

        return [
            'country' => $this->clip(rawurldecode($country), 80),
            'region' => $this->clip(rawurldecode((string) $request->headers->get('CF-Region', '')), 80),
            'city' => $this->clip(rawurldecode((string) $request->headers->get('CF-IPCity', '')), 80),
        ];
    }

    private function externalReferrer(Request $request): ?string
    {
        $referrer = trim((string) $request->headers->get('referer', ''));
        if ($referrer === '' || ! str_starts_with($referrer, 'http')) {
            return null;
        }

        $host = strtolower((string) parse_url($referrer, PHP_URL_HOST));
        $own = strtolower((string) $request->getHost());
        if ($host === '' || $host === $own) {
            return null;
        }

        return $this->clip($referrer, 1000);
    }

    private function lookupPlaceLater(VisitorPageView $view): void
    {
        $ip = (string) $view->ip;
        if (! $this->isPublicIp($ip)) {
            return;
        }

        $id = $view->id;
        dispatch(function () use ($id, $ip): void {
            try {
                $place = Cache::remember('visitor-geo:'.sha1($ip), now()->addDays(7), function () use ($ip) {
                    $response = Http::timeout(2)->connectTimeout(1)->acceptJson()->get('http://ip-api.com/json/'.$ip, [
                        'fields' => 'status,country,regionName,city',
                    ]);
                    if (! $response->ok()) {
                        return ['_miss' => true];
                    }

                    $data = $response->json();
                    if (! is_array($data) || ($data['status'] ?? '') !== 'success') {
                        return ['_miss' => true];
                    }

                    return [
                        'country' => is_string($data['country'] ?? null) ? $data['country'] : null,
                        'region' => is_string($data['regionName'] ?? null) ? $data['regionName'] : null,
                        'city' => is_string($data['city'] ?? null) ? $data['city'] : null,
                    ];
                });
            } catch (Throwable $e) {
                report($e);

                return;
            }

            if (! is_array($place) || ($place['_miss'] ?? false) || ! filled($place['country'] ?? null)) {
                return;
            }

            VisitorPageView::query()->whereKey($id)->whereNull('country')->update([
                'country' => mb_substr((string) $place['country'], 0, 80),
                'region' => filled($place['region'] ?? null) ? mb_substr((string) $place['region'], 0, 80) : null,
                'city' => filled($place['city'] ?? null) ? mb_substr((string) $place['city'], 0, 80) : null,
            ]);
        })->afterResponse();
    }

    private function isPublicIp(string $ip): bool
    {
        return filter_var($ip, FILTER_VALIDATE_IP, FILTER_FLAG_NO_PRIV_RANGE | FILTER_FLAG_NO_RES_RANGE) !== false;
    }

    private function clip(string $value, int $limit): ?string
    {
        $value = trim($value);

        return $value === '' ? null : mb_substr($value, 0, $limit);
    }
}
