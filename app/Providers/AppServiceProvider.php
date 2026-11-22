<?php

namespace App\Providers;

use App\Services\AppSettings;
use App\Services\LlmTranscript;
use App\Services\ViewAs;
use Illuminate\Support\Facades\View;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */
    public function register(): void
    {
        $this->app->singleton(LlmTranscript::class);
    }

    /**
     * Bootstrap any application services.
     */
    public function boot(): void
    {
        View::composer('*', function ($view): void {
            $viewAs = app(ViewAs::class);
            $request = request();
            $view->with('paidFeaturesEnabled', app(AppSettings::class)->paidFeaturesEnabled());
            $view->with('realAdmin', $viewAs->realAdmin($request));
            $view->with('viewAsRole', $viewAs->selected($request));
        });
    }
}
