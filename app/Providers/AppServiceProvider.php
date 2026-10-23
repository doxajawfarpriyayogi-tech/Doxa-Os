<?php

namespace App\Providers;

use Illuminate\Support\ServiceProvider;
use Illuminate\Support\Facades\Schema;

use Illuminate\Pagination\Paginator;

class AppServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        // Bind interfaces to implementations
        $this->app->bind(
            \App\Contracts\LeadServiceInterface::class,
            \App\Services\Lead\LeadIngestionService::class
        );
        $this->app->bind(
            \App\Contracts\ExpenseServiceInterface::class,
            \App\Services\Expense\PettyCashService::class
        );
        $this->app->bind(
            \App\Contracts\RenewalAlertServiceInterface::class,
            \App\Services\Renewal\RenewalAlertService::class
        );
    }

    public function boot(): void
    {
        Schema::defaultStringLength(191);
        Paginator::defaultView('vendor.pagination.custom');
        Paginator::defaultSimpleView('vendor.pagination.custom');

        if (request()->server('HTTP_X_FORWARDED_PROTO') === 'https' || request()->isSecure() || str_contains(request()->header('host', ''), 'trycloudflare.com') || str_contains(request()->header('host', ''), 'lhr.life')) {
            \Illuminate\Support\Facades\URL::forceScheme('https');
        }
    }
}
