<?php

namespace App\Providers;

use App\Models\User;
use Illuminate\Auth\Access\Response;
use Illuminate\Support\Facades\Gate;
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
        // Add ? optional in case this gate should allow guest users.
        Gate::define('view-admin', function (User $user) {
            if ($user->isAdmin()) {
                return Response::allow();
            }

            return Response::denyAsNotFound();
        });
    }
}
