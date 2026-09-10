<?php

declare(strict_types=1);

namespace App\Modules\RolesPermissions\Services;

use App\Core\Services\BaseService;
use App\Modules\RolesPermissions\Exceptions\PermissionInUseException;
use Illuminate\Database\Eloquent\Collection;
use Spatie\Permission\Models\Permission;
use Spatie\Permission\PermissionRegistrar;

class PermissionService extends BaseService
{
    protected string $guard = 'api';

    /**
     * @return Collection<int, Permission>
     */
    public function list(): Collection
    {
        return Permission::withCount('roles')->get();
    }

    public function find(int $id): Permission
    {
        return Permission::withCount('roles')->findOrFail($id);
    }

    public function create(string $name): Permission
    {
        $permission = Permission::create(['name' => $name, 'guard_name' => $this->guard]);

        app(PermissionRegistrar::class)->forgetCachedPermissions();

        return $permission;
    }

    public function update(Permission $permission, string $name): Permission
    {
        $permission->update(['name' => $name]);

        app(PermissionRegistrar::class)->forgetCachedPermissions();

        return $permission;
    }

    /**
     * @throws PermissionInUseException the permission is still attached
     *   to at least one role — see that exception's docblock for why.
     */
    public function delete(Permission $permission): void
    {
        if ($permission->roles()->exists()) {
            throw new PermissionInUseException();
        }

        $permission->delete();

        app(PermissionRegistrar::class)->forgetCachedPermissions();
    }
}
