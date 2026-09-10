<?php

declare(strict_types=1);

namespace App\Modules\RolesPermissions\Services;

use App\Core\Services\BaseService;
use App\Modules\RolesPermissions\Exceptions\RoleInUseException;
use Illuminate\Database\Eloquent\Collection;
use Spatie\Permission\Models\Permission;
use Spatie\Permission\Models\Role;
use Spatie\Permission\PermissionRegistrar;

/**
 * Runtime CRUD over roles, for the admin-facing Roles & Permissions
 * screen. Every role/permission in this platform is created against the
 * "api" guard (this project's default — see RolesAndPermissionsSeeder's
 * docblock for why that match matters), so this service never accepts a
 * guard name as input; it always uses its own.
 */
class RoleService extends BaseService
{
    protected string $guard = 'api';

    /**
     * @return Collection<int, Role>
     */
    public function list(): Collection
    {
        return Role::with('permissions')->withCount('users')->get();
    }

    public function find(int $id): Role
    {
        return Role::with('permissions')->withCount('users')->findOrFail($id);
    }

    /**
     * @param array<int, string> $permissionNames
     */
    public function create(string $name, array $permissionNames = []): Role
    {
        return $this->transaction(function () use ($name, $permissionNames) {
            $role = Role::create(['name' => $name, 'guard_name' => $this->guard]);

            if ($permissionNames !== []) {
                $role->syncPermissions($this->resolvePermissions($permissionNames));
            }

            return $role->load('permissions');
        });
    }

    /**
     * @param array<int, string>|null $permissionNames null leaves the
     *   role's current permissions untouched; an empty array explicitly
     *   clears them — the two are not the same request.
     */
    public function update(Role $role, ?string $name, ?array $permissionNames): Role
    {
        return $this->transaction(function () use ($role, $name, $permissionNames) {
            if ($name !== null) {
                $role->update(['name' => $name]);
            }

            if ($permissionNames !== null) {
                $role->syncPermissions($this->resolvePermissions($permissionNames));
            }

            return $role->load('permissions');
        });
    }

    /**
     * @throws RoleInUseException the role is still assigned to at least
     *   one user — see that exception's docblock for why this blocks
     *   the delete instead of cascading it.
     */
    public function delete(Role $role): void
    {
        if ($role->users()->exists()) {
            throw new RoleInUseException();
        }

        $role->delete();

        app(PermissionRegistrar::class)->forgetCachedPermissions();
    }

    /**
     * @param array<int, string> $names
     * @return Collection<int, Permission>
     */
    protected function resolvePermissions(array $names): Collection
    {
        return Permission::where('guard_name', $this->guard)
            ->whereIn('name', $names)
            ->get();
    }
}
