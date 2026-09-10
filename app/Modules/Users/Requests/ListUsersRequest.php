<?php

declare(strict_types=1);

namespace App\Modules\Users\Requests;

use App\Shared\Requests\BaseRequest;

class ListUsersRequest extends BaseRequest
{
    /**
     * @return array<string, mixed>
     */
    public function rules(): array
    {
        return [
            'role_id' => ['sometimes', 'integer', 'exists:roles,id'],
            'search' => ['sometimes', 'string', 'max:255'],
            // in: not boolean — a query string arrives as text, and
            // Laravel's boolean rule only accepts "1"/"0" (and the JSON
            // true/false a query string never actually contains), not
            // the literal word "true"/"false" a frontend naturally
            // sends in a URL. $request->boolean() in the controller
            // already casts either "true"/"1" the same way; this just
            // has to accept both spellings, not silently reject one.
            'is_active' => ['sometimes', 'in:true,false,1,0'],
            'page' => ['sometimes', 'integer', 'min:1'],
            'per_page' => ['sometimes', 'integer', 'min:1'],
        ];
    }
}
