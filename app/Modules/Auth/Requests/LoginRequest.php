<?php

declare(strict_types=1);

namespace App\Modules\Auth\Requests;

use App\Shared\Requests\BaseRequest;

class LoginRequest extends BaseRequest
{
    /**
     * @return array<string, mixed>
     */
    public function rules(): array
    {
        return [
            'email' => ['required', 'email'],
            'password' => ['required', 'string'],
            'device_name' => ['nullable', 'string', 'max:255'],
            // Which sign-in surface this request came from — the public
            // site's own login, or the staff/admin dashboard's. Defaults to
            // 'public' (see AuthService::login()'s $portal param) so every
            // existing caller that never sends this field keeps working
            // unchanged; only the admin login form sends 'admin'.
            'portal' => ['nullable', 'string', 'in:public,admin'],
        ];
    }
}