<?php

declare(strict_types=1);

namespace App\Modules\RolesPermissions\Requests;

use App\Shared\Requests\BaseRequest;
use Illuminate\Validation\Rule;

class UpdatePermissionRequest extends BaseRequest
{
    /**
     * @return array<string, mixed>
     */
    public function rules(): array
    {
        $permission = $this->route('permission');

        return [
            'name' => [
                'required', 'string', 'max:255',
                Rule::unique('permissions', 'name')->ignore($permission),
            ],
        ];
    }
}
