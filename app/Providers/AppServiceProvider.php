<?php

namespace App\Providers;

use App\Services\SiteSettings;
use Illuminate\Support\Facades\View;
use Illuminate\Support\ServiceProvider;
use Illuminate\View\View as ViewInstance;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */
    public function register(): void
    {
        //
    }

    /**
     * Bootstrap any application services.
     */
    public function boot(SiteSettings $siteSettings): void
    {
        View::composer([
            'components.footer',
            'components.header',
            'components.layouts.app',
            'pages.*',
        ], function (ViewInstance $view) use ($siteSettings): void {
            $view->with('siteSettings', $siteSettings->all());
        });
    }
}
