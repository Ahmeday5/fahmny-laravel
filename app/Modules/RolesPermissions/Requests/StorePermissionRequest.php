<?php

declare(strict_types=1);

namespace App\Modules\RolesPermissions\Requests;

use App\Shared\Requests\BaseRequest;

class StorePermissionRequest extends BaseRequest
{
    /**
     * @return array<string, mixed>
     */
    public function rules(): array
    {
        return [
            'name' => ['required', 'string', 'max:255', 'unique:permissions,name'],
        ];
    }
}
