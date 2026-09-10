<?php

declare(strict_types=1);

namespace App\Modules\Auth\Requests;

use App\Shared\Requests\BaseRequest;

class LogoutRequest extends BaseRequest
{
    /**
     * @return array<string, mixed>
     */
    public function rules(): array
    {
        return [
            // Optional: a client that has no refresh token to hand back
            // (e.g. it was already lost) still ends its access-token
            // session by calling this endpoint with just its Bearer token.
            'refresh_token' => ['nullable', 'string'],
        ];
    }
}
