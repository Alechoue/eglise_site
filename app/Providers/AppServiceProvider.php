<?php

namespace App\Providers;

use App\Models\User;
use App\Services\SiteSettings;
use Illuminate\Support\Facades\Gate;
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
        Gate::before(function (User $user, string $ability, array $arguments): ?bool {
            if (! $user->is_dev) {
                return null;
            }

            if ($ability === 'delete' && ($arguments[0] ?? null) instanceof User && $arguments[0]->is_dev) {
                return false;
            }

            return true;
        });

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
