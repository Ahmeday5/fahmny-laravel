<?php

declare(strict_types=1);

namespace App\Modules\Users\Requests;

use App\Shared\Requests\BaseRequest;
use Illuminate\Validation\Rule;

/**
 * Takes role_id (not a role name) — see StoreUserRequest's docblock for
 * why. Unlike creation, changing a user's role to "parent" here is
 * allowed (an admin correcting a mis-assigned role, say).
 */
class UpdateUserRequest extends BaseRequest
{
    /**
     * @return array<string, mixed>
     */
    public function rules(): array
    {
        $user = $this->route('user');

        return [
            'name' => ['sometimes', 'string', 'min:3', 'max:255'],
            'email' => ['sometimes', 'email', 'max:255', Rule::unique('staff', 'email')->ignore($user)],
            'phone' => ['sometimes', 'nullable', 'string', 'regex:/^01[0125][0-9]{8}$/'],
            'role_id' => ['sometimes', 'integer', 'exists:roles,id'],
        ];
    }

    /**
     * @return array<string, string>
     */
    public function messages(): array
    {
        return [
            'phone.regex' => 'رقم الهاتف يجب أن يكون رقم موبايل مصري صحيح (مثال: 01012345678)',
        ];
    }
}
