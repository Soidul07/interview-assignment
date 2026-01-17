<?php

namespace App\Providers;

use App\Models\ShortUrl;
use App\Models\Company;
use App\Models\Invitation;
use App\Policies\ShortUrlPolicy;
use App\Policies\CompanyPolicy;
use App\Policies\InvitationPolicy;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\ServiceProvider;
use Illuminate\Pagination\Paginator;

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
        Paginator::useBootstrapFive();
        
        Gate::policy(ShortUrl::class, ShortUrlPolicy::class);
        Gate::policy(Company::class, CompanyPolicy::class);
        Gate::policy(Invitation::class, InvitationPolicy::class);
        
        Gate::define('invite-user', function ($user) {
            if (!$user) return false;
            return $user->role === 'superadmin' || $user->role === 'admin';
        });
    }
}
