<?php

declare(strict_types=1);

namespace App\Modules\Auth\Database\Seeders;

use App\Models\Staff;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

/**
 * Creates the one admin account every environment needs to bootstrap the
 * platform. There is no public "sign up as admin" flow — this seeder, run
 * once per environment, is the only place an admin account is created
 * directly; every other admin (if ever needed) would be promoted by an
 * existing admin, not self-registered.
 *
 * Must run after RolesAndPermissionsSeeder — it assigns the 'admin' role,
 * which has to already exist.
 */
class AdminUserSeeder extends Seeder
{
    public function run(): void
    {
        $email = config('admin.seed_email');
        $password = config('admin.seed_password');

        if (! $email || ! $password) {
            $this->command?->warn(
                'Skipping admin seed: ADMIN_SEED_EMAIL / ADMIN_SEED_PASSWORD not set in .env.',
            );

            return;
        }

        $admin = Staff::firstOrCreate(
            ['email' => $email],
            [
                'name' => config('admin.seed_name'),
                'password' => Hash::make($password),
                'email_verified_at' => now(),
                'is_active' => true,
            ],
        );

        if (! $admin->hasRole('admin')) {
            $admin->assignRole('admin');
        }
    }
}
