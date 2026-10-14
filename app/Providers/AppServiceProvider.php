<?php

namespace App\Providers;

use App\Models\Organization;
use App\Models\User;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\View;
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
        View::composer('layouts.navigation', function ($view): void {
            $organizations = collect();
            $organizationContext = session('system_admin.organization_context', 'all');
            $pendingRequestCount = 0;

            if (Auth::check() && (request()->routeIs('system-admin.*') || request()->routeIs('events.*'))) {
                $organizations = Organization::where('status', 'approved')->orderBy('name')->get();
            }

            $user = Auth::user();

            if ($user instanceof User && $user->hasRole('system_admin')) {
                $pendingRequestCount = Organization::where('status', 'pending')->count();
            }

            $view->with(compact('organizations', 'organizationContext', 'pendingRequestCount'));
        });
    }
}
