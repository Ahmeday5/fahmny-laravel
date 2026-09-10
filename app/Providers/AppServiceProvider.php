<?php

namespace App\Providers;

use Illuminate\Cache\RateLimiting\Limit;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Http\Request;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\Date;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\RateLimiter;
use Illuminate\Support\Facades\URL;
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
        $this->configureModels();
        $this->configureDatabase();
        $this->configureUrl();
        $this->configureDate();
        $this->configureRateLimiting();
    }

    /**
     * Configure Eloquent's global behavior.
     */
    private function configureModels(): void
    {
        Model::unguard(false);
        Model::shouldBeStrict(! $this->app->isProduction());
        Model::preventLazyLoading(! $this->app->isProduction());
        Model::preventSilentlyDiscardingAttributes(! $this->app->isProduction());
        Model::preventAccessingMissingAttributes(! $this->app->isProduction());
        Model::automaticallyEagerLoadRelationships();
    }

    /**
     * Configure database-wide defaults.
     */
    private function configureDatabase(): void
    {
        DB::prohibitDestructiveCommands($this->app->isProduction());
    }

    /**
     * Force HTTPS URL generation in production.
     */
    private function configureUrl(): void
    {
        URL::forceScheme($this->app->isProduction() ? 'https' : 'http');
    }

    /**
     * Configure default date/time behavior.
     */
    private function configureDate(): void
    {
        Date::use(Carbon::class);
    }

    /**
     * Register named rate limiters for the API.
     *
     * `bootstrap/app.php` applies the "api" limiter to every API route via
     * `throttleApi()`. A separate, stricter "auth" limiter is defined here
     * for future authentication endpoints (login, register, password
     * reset) to opt into explicitly with `->middleware('throttle:auth')`,
     * since brute-force-sensitive endpoints need a tighter limit than
     * general API traffic.
     */
    private function configureRateLimiting(): void
    {
        RateLimiter::for('api', function (Request $request) {
            return Limit::perMinute(config('rate-limiting.api_per_minute'))
                ->by($request->user()?->getAuthIdentifier() ?? $request->ip());
        });

        RateLimiter::for('auth', function (Request $request) {
            return Limit::perMinute(config('rate-limiting.auth_per_minute'))
                ->by($request->ip());
        });
    }
}
