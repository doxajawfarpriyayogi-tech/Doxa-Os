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

        $host = request()->header('x-forwarded-host') ?: request()->header('host', '');
        $isCloudflare = str_contains($host, 'trycloudflare.com') 
            || str_contains($host, 'cloudflare') 
            || str_contains($host, 'lhr.life')
            || request()->header('cf-ray') !== null
            || request()->header('cf-connecting-ip') !== null;

        $isHttps = request()->server('HTTP_X_FORWARDED_PROTO') === 'https'
            || request()->header('x-forwarded-proto') === 'https'
            || request()->isSecure()
            || $isCloudflare;

        if ($isHttps) {
            \Illuminate\Support\Facades\URL::forceScheme('https');
        }

        $basePath = '';
        $reqUri = request()->getRequestUri() ?? '';
        $configuredPath = parse_url(config('app.url') ?? '', PHP_URL_PATH);
        if (str_starts_with($reqUri, '/Project/DoxaOs') || str_contains(request()->getBaseUrl() ?? '', 'Project/DoxaOs')) {
            $basePath = '/Project/DoxaOs';
        } elseif (!$isCloudflare && !empty($configuredPath) && request()->getPort() != 8000) {
            $basePath = rtrim($configuredPath, '/');
        }

        if ($isCloudflare && !empty($host)) {
            \Illuminate\Support\Facades\URL::forceRootUrl("https://{$host}{$basePath}");
        } elseif (request()->getHost() === '127.0.0.1' && request()->getPort() == 8000) {
            \Illuminate\Support\Facades\URL::forceRootUrl("http://127.0.0.1:8000");
        } elseif (request()->getHost() === 'localhost' && request()->getPort() == 8000) {
            \Illuminate\Support\Facades\URL::forceRootUrl("http://localhost:8000");
        } elseif ($appUrl = config('app.url')) {
            \Illuminate\Support\Facades\URL::forceRootUrl($appUrl);
        }
    }
}
