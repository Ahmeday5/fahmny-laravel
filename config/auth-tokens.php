<?php

declare(strict_types=1);

return [

    /*
    |--------------------------------------------------------------------------
    | Access Token Lifetime
    |--------------------------------------------------------------------------
    |
    | How long a Sanctum access token stays valid after login/refresh, in
    | minutes. Short by design — it's sent on every API request, so a
    | leaked one should stop working quickly on its own.
    |
    */

    'access_ttl_minutes' => (int) env('ACCESS_TOKEN_TTL_MINUTES', 15),

    /*
    |--------------------------------------------------------------------------
    | Refresh Token Lifetime
    |--------------------------------------------------------------------------
    |
    | How long a refresh token (database/App\Modules\Auth\Models\RefreshToken)
    | stays valid after being issued, in days. Long-lived but single-use —
    | see RefreshTokenService for the rotate-on-use behavior.
    |
    */

    'refresh_ttl_days' => (int) env('REFRESH_TOKEN_TTL_DAYS', 30),

];