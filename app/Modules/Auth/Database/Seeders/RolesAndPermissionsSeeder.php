<?php

declare(strict_types=1);

namespace App\Modules\Auth\Database\Seeders;

use Illuminate\Database\Seeder;
use Spatie\Permission\Models\Permission;
use Spatie\Permission\Models\Role;
use Spatie\Permission\PermissionRegistrar;

/**
 * Creates the platform's baseline roles and permissions.
 *
 * This is intentionally the *starting* permission set, not the final one —
 * the admin-facing Roles & Permissions module (a later step) lets an admin
 * create/edit/delete permissions and assign them to roles at runtime. What
 * this seeder guarantees is that the system is never left with zero roles
 * or an admin who owns nothing.
 *
 * Every role/permission is created against the "api" guard, matching this
 * project's default auth guard (config/auth.php: AUTH_GUARD=api, Sanctum).
 * A role created under the wrong guard silently fails to attach to a User
 * later — HasRoles resolves the guard from the authenticatable model.
 */
class RolesAndPermissionsSeeder extends Seeder
{
    protected string $guard = 'api';

    /**
     * Every module's permissions follow the same CRUD shape:
     * {resource}.view / .create / .update / .delete (courses and bookings
     * use the "-own" suffix, matching Role::update()'s teacher grant
     * below, since a teacher's access there is scoped to what they own).
     *
     * "view" is deliberately not implied by create/update/delete at the
     * database level — Spatie has no concept of one permission requiring
     * another. It's enforced one layer up instead: the admin-facing
     * Roles UI (and StoreRoleRequest/UpdateRoleRequest's validation)
     * refuses to save a role with .update or .delete checked unless
     * .view is checked too, since editing or deleting something you
     * cannot even list makes no practical sense.
     *
     * @var array<int, string>
     */
    protected array $resources = [
        'roles',
        'permissions',
        'users',
        'courses-own',
        'bookings-own',
    ];

    public function run(): void
    {
        // Spatie caches role/permission lookups; creating rows directly via
        // Eloquent (as this seeder does) bypasses the cache-flushing events
        // that firstOrCreate() on the package's own models would otherwise
        // trigger reliably, so the cache is cleared explicitly at the end.
        app(PermissionRegistrar::class)->forgetCachedPermissions();

        $permissions = $this->createPermissions();
        $roles = $this->createRoles();

        $roles['admin']->syncPermissions($permissions);

        $roles['teacher']->syncPermissions([
            'courses-own.view', 'courses-own.create', 'courses-own.update', 'courses-own.delete',
            'bookings-own.view', 'bookings-own.create', 'bookings-own.update', 'bookings-own.delete',
        ]);

        // Parents have no admin-area permissions — their access to their
        // own account/children data is ownership-based, not permission-
        // based (a parent never needs a Spatie permission to see their
        // own child's grades; that's an authorization check on the
        // resource, not a role capability).

        app(PermissionRegistrar::class)->forgetCachedPermissions();
    }

    /**
     * @return \Illuminate\Support\Collection<int, Permission>
     */
    protected function createPermissions(): \Illuminate\Support\Collection
    {
        $names = collect($this->resources)
            ->flatMap(fn (string $resource) => [
                "{$resource}.view",
                "{$resource}.create",
                "{$resource}.update",
                "{$resource}.delete",
            ]);

        return $names->map(
            fn (string $name) => Permission::firstOrCreate(
                ['name' => $name, 'guard_name' => $this->guard],
            ),
        );
    }

    /**
     * @return array<string, Role>
     */
    protected function createRoles(): array
    {
        $names = ['admin', 'teacher', 'parent'];

        return collect($names)
            ->mapWithKeys(fn (string $name) => [
                $name => Role::firstOrCreate(
                    ['name' => $name, 'guard_name' => $this->guard],
                ),
            ])
            ->all();
    }
}
