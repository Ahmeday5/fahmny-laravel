<?php

declare(strict_types=1);

namespace App\Modules\RolesPermissions\Resources;

use App\Shared\Resources\BaseResource;
use Illuminate\Http\Request;

/**
 * @mixin \Spatie\Permission\Models\Permission
 */
class PermissionResource extends BaseResource
{
    /**
     * @return array<string, mixed>
     */
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->id,
            'name' => $this->name,
            // Only present when the query added it (withCount('roles')) —
            // the list endpoint does, a role's nested permissions don't
            // need to re-fetch it.
            'roles_count' => $this->whenCounted('roles'),
            'created_at' => $this->created_at,
        ];
    }
}
