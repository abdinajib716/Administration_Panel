<?php

namespace App\Providers;

use App\Models\User;
use App\Support\NovaBranding;
use Cajiib\Settings\Settings;
use Illuminate\Support\Facades\Gate;
use Laravel\Fortify\Features;
use Laravel\Nova\Menu\MenuItem;
use Laravel\Nova\Menu\MenuSection;
use Laravel\Nova\Nova;
use Laravel\Nova\NovaApplicationServiceProvider;

class NovaServiceProvider extends NovaApplicationServiceProvider
{
    /**
     * Bootstrap any application services.
     */
    public function boot(): void
    {
        NovaBranding::register();

        parent::boot();

        Nova::footer(fn () => '
            <div style="text-align: center; width: 100%; line-height: 1.7;">
                <div>Powered by Cajiib Creative</div>
                <div>&copy; 2026 Cajiib Creative</div>
            </div>
        ');

        Nova::mainMenu(fn () => [
            MenuSection::dashboard(\App\Nova\Dashboards\Main::class)
                ->icon('chart-bar'),

            MenuSection::make('Access Control', [
                MenuItem::make('Settings', '/settings')
                    ->activeWhen(fn ($request, $url) => $request->is('*/settings'))
                    ->canSee(fn ($request) => $request->user()?->hasRole('Super Admin') || $request->user()?->can('settings.view')),
                MenuItem::resource(\App\Nova\User::class),
                MenuItem::resource(\App\Nova\Role::class),
                MenuItem::resource(\App\Nova\Permission::class),
                MenuItem::resource(\App\Nova\Language::class),
                MenuItem::resource(\App\Nova\ActivityLog::class),
            ], 'lock-closed')->collapsable(),
        ]);
    }

    /**
     * Register the configurations for Laravel Fortify.
     */
    protected function fortify(): void
    {
        Nova::fortify()
            ->features([
                Features::updatePasswords(),
                // Features::emailVerification(),
                // Features::twoFactorAuthentication(['confirm' => true, 'confirmPassword' => true]),
            ])
            ->register();
    }

    /**
     * Register the Nova routes.
     */
    protected function routes(): void
    {
        Nova::routes()
            ->withAuthenticationRoutes(default: true)
            ->withPasswordResetRoutes()
            ->withoutEmailVerificationRoutes()
            ->register();
    }

    /**
     * Register the Nova gate.
     *
     * This gate determines who can access Nova in non-local environments.
     */
    protected function gate(): void
    {
        Gate::define('viewNova', function (User $user) {
            return $user->email === 'admin@administration-panel.mrk.so'
                || $user->hasRole('Super Admin')
                || $user->can('dashboard.view');
        });
    }

    /**
     * Get the dashboards that should be listed in the Nova sidebar.
     *
     * @return array<int, \Laravel\Nova\Dashboard>
     */
    protected function dashboards(): array
    {
        return [
            \App\Nova\Dashboards\Main::make()->showRefreshButton(),
        ];
    }

    /**
     * Get the tools that should be listed in the Nova sidebar.
     *
     * @return array<int, \Laravel\Nova\Tool>
     */
    public function tools(): array
    {
        return [
            Settings::make()
                ->canSee(fn ($request) => $request->user()?->hasRole('Super Admin') || $request->user()?->can('settings.view')),
        ];
    }

    /**
     * Register any application services.
     */
    public function register(): void
    {
        parent::register();

        //
    }
}
