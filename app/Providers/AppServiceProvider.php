<?php

namespace App\Providers;

use Illuminate\Support\ServiceProvider;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Pagination\Paginator;
use Illuminate\Cache\RateLimiting\Limit;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\RateLimiter;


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
        RateLimiter::for('pendaftaran', fn(Request $request) => Limit::perMinute(5)->by($request->ip()));
        RateLimiter::for('cek-nim', fn(Request $request) => Limit::perMinute(10)->by($request->ip()));

        Model::preventLazyLoading(! app()->isProduction());
        Paginator::defaultView('pagination::default');
    }
}
