<?php

declare(strict_types=1);

namespace App\Modules\RolesPermissions\Requests;

use App\Modules\RolesPermissions\Requests\Concerns\ValidatesPermissionCoherence;
use App\Shared\Requests\BaseRequest;
use Illuminate\Validation\Rule;

class UpdateRoleRequest extends BaseRequest
{
    use ValidatesPermissionCoherence;

    /**
     * @return array<string, mixed>
     */
    public function rules(): array
    {
        $role = $this->route('role');

        return [
            'name' => [
                'sometimes', 'string', 'max:255',
                Rule::unique('roles', 'name')->ignore($role),
            ],
            // Present-but-empty ([]) explicitly clears all permissions;
            // the key being absent entirely leaves them untouched — see
            // RoleService::update()'s $permissionNames docblock.
            'permissions' => ['sometimes', 'array'],
            'permissions.*' => ['string', 'exists:permissions,name'],
        ];
    }
}
