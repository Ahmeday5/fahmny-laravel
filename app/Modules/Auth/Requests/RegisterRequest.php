<?php

declare(strict_types=1);

namespace App\Modules\Auth\Requests;

use App\Shared\Requests\BaseRequest;
use Illuminate\Validation\Rules\Password;

/**
 * Public registration — parents only (see AuthService::register()). There
 * is no "account type" field: every registration through this endpoint
 * becomes a parent account, matching ui/website/auth/register.html and
 * its "teachers/admins are provisioned by the admin dashboard" comment.
 */
class RegisterRequest extends BaseRequest
{
    /**
     * @return array<string, mixed>
     */
    public function rules(): array
    {
        return [
            'name' => ['required', 'string', 'min:3', 'max:255'],
            // Egyptian mobile number: 01 followed by 0/1/2/5 and 8 more
            // digits — matches the check already enforced client-side in
            // ui/shared/js/auth.js (validatePhone).
            'phone' => ['required', 'string', 'regex:/^01[0125][0-9]{8}$/'],
            'email' => ['required', 'email', 'max:255', 'unique:parents,email'],
            'password' => ['required', 'confirmed', Password::defaults()],
            'agree_to_terms' => ['required', 'accepted'],
            'device_name' => ['nullable', 'string', 'max:255'],
        ];
    }

    /**
     * @return array<string, string>
     */
    public function messages(): array
    {
        return [
            'phone.regex' => 'رقم الهاتف يجب أن يكون رقم موبايل مصري صحيح (مثال: 01012345678)',
            'agree_to_terms.accepted' => 'يجب الموافقة على الشروط والأحكام لإتمام التسجيل',
            'agree_to_terms.required' => 'يجب الموافقة على الشروط والأحكام لإتمام التسجيل',
        ];
    }
}
