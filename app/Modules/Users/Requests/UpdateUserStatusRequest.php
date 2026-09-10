<?php

declare(strict_types=1);

namespace App\Modules\Users\Requests;

use App\Shared\Requests\BaseRequest;

class UpdateUserStatusRequest extends BaseRequest
{
    /**
     * @return array<string, mixed>
     */
    public function rules(): array
    {
        return [
            'is_active' => ['required', 'boolean'],
        ];
    }
}
