<?php

declare(strict_types=1);

namespace App\Modules\RolesPermissions\Resources;

use App\Shared\Resources\BaseResource;
use Illuminate\Http\Request;

/**
 * @mixin \Spatie\Permission\Models\Role
 */
class RoleResource extends BaseResource
{
    /**
     * @return array<string, mixed>
     */
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->id,
            'name' => $this->name,
            'permissions' => $this->whenLoaded(
                'permissions',
                fn () => $this->permissions->pluck('name'),
            ),
            // Present when the query added it (withCount('users')) — how
            // many accounts hold this role, e.g. to warn an admin before
            // they attempt to delete it (see RoleService::delete()).
            'users_count' => $this->whenCounted('users'),
            'created_at' => $this->created_at,
        ];
    }
}
