<?php

declare(strict_types=1);

namespace App\Modules\RolesPermissions;

use App\Core\Support\ModuleServiceProvider;

/**
 * Boots the Roles & Permissions module: runtime CRUD over Spatie roles
 * and permissions, and assigning a role to a user.
 *
 * The platform's *initial* roles/permissions (admin, teacher, parent and
 * their starting permission set) are seeded once by
 * App\Modules\Auth\Database\Seeders\RolesAndPermissionsSeeder — that
 * seeder is a bootstrapping concern (every environment needs a non-empty
 * system to start from) and stays in the Auth module. This module is the
 * separate, ongoing concern of an admin managing that data afterward,
 * through the API, for the lifetime of the running system.
 */
class RolesPermissionsServiceProvider extends ModuleServiceProvider
{
    protected function modulePath(): string
    {
        return __DIR__;
    }

    protected function moduleName(): string
    {
        return 'RolesPermissions';
    }

    /**
     * @var array<int, string>
     */
    protected array $permissions = [
        'roles.view', 'roles.create', 'roles.update', 'roles.delete',
        'permissions.view', 'permissions.create', 'permissions.update', 'permissions.delete',
    ];
}
