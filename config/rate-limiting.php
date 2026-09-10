<?php

declare(strict_types=1);

return [

    /*
    |--------------------------------------------------------------------------
    | API Rate Limit
    |--------------------------------------------------------------------------
    |
    | Requests per minute allowed for the general "api" named limiter,
    | applied to every API route via throttleApi() in bootstrap/app.php.
    | Keyed by authenticated user id when available, otherwise by IP.
    |
    */

    'api_per_minute' => (int) env('API_RATE_LIMIT_PER_MINUTE', 60),

    /*
    |--------------------------------------------------------------------------
    | Auth Rate Limit
    |--------------------------------------------------------------------------
    |
    | Requests per minute allowed for the stricter "auth" named limiter,
    | intended for brute-force-sensitive endpoints (login, register,
    | password reset) once they exist. Keyed by IP.
    |
    */

    'auth_per_minute' => (int) env('AUTH_RATE_LIMIT_PER_MINUTE', 5),

];
