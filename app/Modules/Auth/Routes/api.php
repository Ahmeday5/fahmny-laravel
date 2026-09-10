<?php

declare(strict_types=1);

use App\Modules\Auth\Controllers\LoginController;
use App\Modules\Auth\Controllers\LogoutController;
use App\Modules\Auth\Controllers\RefreshTokenController;
use App\Modules\Auth\Controllers\RegisterController;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Auth Module API Routes
|--------------------------------------------------------------------------
|
| Loaded by AuthServiceProvider (via ModuleServiceProvider::registerRoutes)
| under the "api" middleware group and the "/api" prefix — a route defined
| here as "/auth/login" is reachable at "/api/auth/login".
|
| "throttle:auth" is the stricter, brute-force-sensitive limiter defined
| in AppServiceProvider — every credential-checking endpoint in this
| module (login now; register, refresh, forgot/reset-password later)
| opts into it explicitly, on top of the general "api" limiter every
| route already gets from bootstrap/app.php.
|
*/

Route::prefix('auth')->middleware('throttle:auth')->group(function () {
    Route::post('register', RegisterController::class);
    Route::post('login', LoginController::class);
    Route::post('refresh', RefreshTokenController::class);
});

/*
| Logout requires a valid access token — unlike login/refresh, there is
| no "guest" version of ending a session. No throttle:auth here: a
| logout attempt isn't a credential-guessing target the way login is.
|
| "auth:api,api-parents" (not "auth:sanctum"): a Bearer token here might
| belong to either audience — a Staff account (guard "api", provider
| "staff") or a ParentAccount (guard "api-parents", provider "parents").
| Laravel tries each guard in the list in order and uses whichever one
| actually authenticates the token, so this one route serves logout for
| both without needing two separate endpoints. Naming a guard "sanctum"
| here would make Laravel's Authenticate middleware call
| Auth::shouldUse('sanctum') for the rest of the request — but neither of
| this project's guards is named "sanctum" (config/auth.php), so anything
| downstream that falls back to config('auth.defaults.guard') (e.g.
| Spatie's Role::users()/withCount('users')) would resolve a guard name
| with no matching entry in auth.guards and fail. Naming the actual
| guards keeps the guard Laravel ends up using consistent with what's
| configured.
*/
Route::middleware('auth:api,api-parents')->prefix('auth')->group(function () {
    Route::post('logout', [LogoutController::class, 'logout']);
    Route::post('logout-all', [LogoutController::class, 'logoutAll']);
});
