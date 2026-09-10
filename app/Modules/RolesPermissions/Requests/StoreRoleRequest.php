<?php

declare(strict_types=1);

namespace App\Modules\RolesPermissions\Requests;

use App\Modules\RolesPermissions\Requests\Concerns\ValidatesPermissionCoherence;
use App\Shared\Requests\BaseRequest;

class StoreRoleRequest extends BaseRequest
{
    use ValidatesPermissionCoherence;

    /**
     * @return array<string, mixed>
     */
    public function rules(): array
    {
        return [
            'name' => ['required', 'string', 'max:255', 'unique:roles,name'],
            'permissions' => ['sometimes', 'array'],
            'permissions.*' => ['string', 'exists:permissions,name'],
        ];
    }
}
