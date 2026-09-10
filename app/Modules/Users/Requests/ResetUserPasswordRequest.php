<?php

declare(strict_types=1);

namespace App\Modules\Users\Requests;

use App\Shared\Requests\BaseRequest;

/**
 * Admin-triggered reset — no fields at all, deliberately: the admin
 * never supplies (or even sees) the new password. The system generates
 * it, the same way UserService::create() does, and only the target
 * user ever receives it, by email.
 */
class ResetUserPasswordRequest extends BaseRequest
{
    /**
     * @return array<string, mixed>
     */
    public function rules(): array
    {
        return [];
    }
}
