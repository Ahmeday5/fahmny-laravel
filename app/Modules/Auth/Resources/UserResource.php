<?php

declare(strict_types=1);

namespace App\Modules\Auth\Resources;

use App\Models\Staff;
use App\Shared\Resources\BaseResource;
use Illuminate\Http\Request;

/**
 * The shape of an authenticated account in any API response, project-wide
 * — works for both a `Staff` account (admin/teacher/editor/viewer) and a
 * `ParentAccount`. A staff account is expected to hold exactly one role
 * (admin/teacher, or a custom one an admin created, are mutually exclusive
 * by how accounts are provisioned); a parent holds none at all — see
 * ParentAccount's own docblock for why.
 *
 * Both role_id and role (the name) are returned for a staff account: the
 * frontend sends role_id back on create/update (a role's name isn't a
 * stable identifier — an admin can rename or delete roles at runtime via
 * the Roles module, so a dropdown keys its options by id and just
 * displays the name), while role stays for anything that only needs to
 * display or branch on it. For a parent, both are simply null.
 *
 * @mixin \App\Models\Staff
 * @mixin \App\Models\ParentAccount
 */
class UserResource extends BaseResource
{
    /**
     * @return array<string, mixed>
     */
    public function toArray(Request $request): array
    {
        $isStaff = $this->resource instanceof Staff;
        $role = $isStaff ? $this->roles->first() : null;

        return [
            'id' => $this->id,
            'name' => $this->name,
            'email' => $this->email,
            'phone' => $this->phone,
            'role_id' => $role?->id,
            'role' => $isStaff ? $role?->name : 'parent',
            'is_active' => $this->is_active,
            'email_verified_at' => $this->email_verified_at,
            'last_login_at' => $this->last_login_at,
            'created_at' => $this->created_at,
        ];
    }
}
