<?php

namespace App\Providers;

use App\Models\User;
use Illuminate\Auth\Access\Response;
use Illuminate\Cache\RateLimiting\Limit;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Http\Request;
use Illuminate\Pagination\Paginator;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\Facades\RateLimiter;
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
        // API: paling banyak 30 permintaan per menit dari satu alamat IP
        RateLimiter::for('api', fn (Request $request) => $request->user()
            ? Limit::perMinute(60)->by('user:'.$request->user()->id)
            : Limit::perMinute(30)->by('ip:'.$request->ip()));
        RateLimiter::for('login', fn (Request $request) => Limit::perMinute(5)->by(strtolower((string) $request->string('email')).'|'.$request->ip()));

        RateLimiter::for('pendaftaran', fn (Request $request) => Limit::perMinute(5)->by($request->ip()));
        RateLimiter::for('cek-nim', fn (Request $request) => Limit::perMinute(10)->by($request->ip()));

        // Gate: izin yang tidak terikat satu model. Hanya admin yang boleh melihat daftar user
        Gate::define('kelola-user', fn (User $user) => $user->role === 'admin'
            ? Response::allow()
            : Response::deny('Hanya admin yang boleh melihat daftar user.'));

        Model::preventLazyLoading(! app()->isProduction());
        Paginator::defaultView('pagination::default');
    }
}
