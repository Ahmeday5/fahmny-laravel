<?php

declare(strict_types=1);

namespace App\Modules\Users\Requests;

use App\Shared\Requests\BaseRequest;
use Illuminate\Validation\Rules\Password;

/**
 * Self-service password change — any authenticated user (parent,
 * teacher, admin, or a custom staff role), changing their own password
 * while already logged in. Requires the current password, unlike the
 * admin-triggered reset (ResetUserPasswordRequest), which exists
 * specifically for when the user can't log in to prove they know it.
 */
class ChangeOwnPasswordRequest extends BaseRequest
{
    /**
     * @return array<string, mixed>
     */
    public function rules(): array
    {
        return [
            'current_password' => ['required', 'string'],
            'password' => ['required', 'confirmed', Password::defaults()],
        ];
    }
}
