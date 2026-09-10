<?php

namespace Database\Seeders;

use App\Modules\Auth\Database\Seeders\AdminUserSeeder;
use App\Modules\Auth\Database\Seeders\RolesAndPermissionsSeeder;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Seed the application's database.
     *
     * Order matters: roles/permissions must exist before AdminUserSeeder
     * can assign the 'admin' role to the seeded admin account.
     */
    public function run(): void
    {
        $this->call([
            RolesAndPermissionsSeeder::class,
            AdminUserSeeder::class,
        ]);
    }
}
