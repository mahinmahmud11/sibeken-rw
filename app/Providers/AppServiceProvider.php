<?php

namespace App\Providers;

use Illuminate\Support\ServiceProvider;
use Illuminate\Support\Facades\Blade;
use Illuminate\Support\Facades\Gate;
use App\Models\User;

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
        Blade::component('layouts.app', 'app-layout');

        // Define missing Gates
        Gate::define('admin', function (User $user) {
            return $user->isAdmin();
        });

        Gate::define('manage-bansos', function (User $user) {
            return $user->isPengurusRw();
        });

        Gate::define('pengurus-rw', function (User $user) {
            return $user->isPengurusRw();
        });

        Gate::define('manage-warga', function (User $user) {
            return $user->hasRole(['admin', 'ketua_rw', 'sekretaris', 'ketua_rt']);
        });
    }
}