<?php

use App\Models\ParentAccount;
use App\Models\Staff;

return [

    /*
    |--------------------------------------------------------------------------
    | Authentication Defaults
    |--------------------------------------------------------------------------
    |
    | This option defines the default authentication "guard" and password
    | reset "broker" for your application. You may change these values
    | as required, but they're a perfect start for most applications.
    |
    */

    'defaults' => [
        'guard' => env('AUTH_GUARD', 'api'),
        'passwords' => env('AUTH_PASSWORD_BROKER', 'staff'),
    ],

    /*
    |--------------------------------------------------------------------------
    | Authentication Guards
    |--------------------------------------------------------------------------
    |
    | Two Sanctum guards, one per audience — "api" resolves a Staff (the
    | admin dashboard) and "api-parents" resolves a ParentAccount (the
    | public site). Both a staff member and a parent authenticate the exact
    | same way (Bearer token via Sanctum); which guard a request uses
    | determines which table/model `auth()->user()` returns.
    |
    | AuthService::login()'s $portal check is what actually enforces "a
    | parent's token never grants staff access" — the two-guard split here
    | is what makes that enforceable at all (a Staff token literally cannot
    | resolve a ParentAccount and vice versa, since each guard's provider
    | only ever looks in its own table).
    |
    */

    'guards' => [
        'web' => [
            'driver' => 'session',
            'provider' => 'staff',
        ],

        'api' => [
            'driver' => 'sanctum',
            'provider' => 'staff',
        ],

        'api-parents' => [
            'driver' => 'sanctum',
            'provider' => 'parents',
        ],
    ],

    /*
    |--------------------------------------------------------------------------
    | User Providers
    |--------------------------------------------------------------------------
    |
    | Two providers, one per table — see the guards above.
    |
    */

    'providers' => [
        'staff' => [
            'driver' => 'eloquent',
            'model' => env('AUTH_STAFF_MODEL', Staff::class),
        ],

        'parents' => [
            'driver' => 'eloquent',
            'model' => env('AUTH_PARENT_MODEL', ParentAccount::class),
        ],
    ],

    /*
    |--------------------------------------------------------------------------
    | Resetting Passwords
    |--------------------------------------------------------------------------
    |
    | These configuration options specify the behavior of Laravel's password
    | reset functionality, including the table utilized for token storage
    | and the user provider that is invoked to actually retrieve users.
    |
    | The expiry time is the number of minutes that each reset token will be
    | considered valid. This security feature keeps tokens short-lived so
    | they have less time to be guessed. You may change this as needed.
    |
    | The throttle setting is the number of seconds a user must wait before
    | generating more password reset tokens. This prevents the user from
    | quickly generating a very large amount of password reset tokens.
    |
    | One shared `password_reset_tokens` table (keyed by email, not a user
    | id — see its migration) serves both brokers: an email is unique
    | within staff and unique within parents, but nothing stops the two
    | tables sharing an email address between a staff row and a parent row,
    | so AuthService resolves which table actually owns a given reset
    | request rather than the broker alone disambiguating it.
    |
    */

    'passwords' => [
        'staff' => [
            'provider' => 'staff',
            'table' => env('AUTH_PASSWORD_RESET_TOKEN_TABLE', 'password_reset_tokens'),
            'expire' => 60,
            'throttle' => 60,
        ],

        'parents' => [
            'provider' => 'parents',
            'table' => env('AUTH_PASSWORD_RESET_TOKEN_TABLE', 'password_reset_tokens'),
            'expire' => 60,
            'throttle' => 60,
        ],
    ],

    /*
    |--------------------------------------------------------------------------
    | Password Confirmation Timeout
    |--------------------------------------------------------------------------
    |
    | Here you may define the number of seconds before a password confirmation
    | window expires and users are asked to re-enter their password via the
    | confirmation screen. By default, the timeout lasts for three hours.
    |
    */

    'password_timeout' => env('AUTH_PASSWORD_TIMEOUT', 10800),

];
