<?php

declare(strict_types=1);

namespace App\Modules\Auth\Requests;

use App\Shared\Requests\BaseRequest;

class RefreshTokenRequest extends BaseRequest
{
    /**
     * @return array<string, mixed>
     */
    public function rules(): array
    {
        return [
            'refresh_token' => ['required', 'string'],
            'device_name' => ['nullable', 'string', 'max:255'],
        ];
    }
}
