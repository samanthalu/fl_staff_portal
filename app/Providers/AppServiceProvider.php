<?php

namespace App\Providers;

use App\Enums\UserType;
use Illuminate\Support\ServiceProvider;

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
    public function boot(): void
    {
        $this->registerAuthorizationGates();
    }

    /**
     * Register authorization gates for the application.
     */
    private function registerAuthorizationGates(): void
    {
        \Illuminate\Support\Facades\Gate::before(function ($user, $ability) {
            // Grant full access if user is admin type OR has super_admin role
            return ($user?->type === UserType::Admin->value || $user?->hasRole('super_admin')) ? true : null;
        });
    }
}
