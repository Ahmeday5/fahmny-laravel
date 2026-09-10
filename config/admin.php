<?php

declare(strict_types=1);

return [

    /*
    |--------------------------------------------------------------------------
    | Seeded Admin Account
    |--------------------------------------------------------------------------
    |
    | Credentials for the one admin account created by
    | App\Modules\Auth\Database\Seeders\AdminUserSeeder. Read from the
    | environment (never hardcoded in the seeder) so every environment
    | (local, staging, production) seeds its own admin with its own
    | password instead of sharing one committed to source control.
    |
    */

    'seed_name' => env('ADMIN_SEED_NAME', 'Platform Admin'),

    'seed_email' => env('ADMIN_SEED_EMAIL'),

    'seed_password' => env('ADMIN_SEED_PASSWORD'),

];