<?php

declare(strict_types=1);

namespace App\Modules\RolesPermissions\Requests\Concerns;

use Illuminate\Contracts\Validation\Validator;

/**
 * Enforces one rule across the whole `permissions` array on a role:
 * checking {resource}.update or {resource}.delete for a resource
 * requires {resource}.view to be checked too for that same resource.
 *
 * This isn't expressible as a per-field Laravel validation rule (it
 * looks at the shape of the whole array, deriving "resource" from each
 * permission name), so it runs as an extra pass via withValidator().
 * Spatie itself has no concept of one permission requiring another —
 * this is purely this platform's own policy for what a coherent role
 * looks like: granting the ability to change or remove something
 * without being able to see it first makes no practical sense.
 */
trait ValidatesPermissionCoherence
{
    public function withValidator(Validator $validator): void
    {
        $validator->after(function (Validator $validator) {
            if (! $this->has('permissions')) {
                return;
            }

            $permissions = collect($this->input('permissions', []));

            $resourcesNeedingView = $permissions
                ->filter(fn (string $name) => str_ends_with($name, '.update') || str_ends_with($name, '.delete'))
                ->map(fn (string $name) => substr($name, 0, strrpos($name, '.')))
                ->unique();

            foreach ($resourcesNeedingView as $resource) {
                if (! $permissions->contains("{$resource}.view")) {
                    $validator->errors()->add(
                        'permissions',
                        "منح صلاحية التعديل أو الحذف على \"{$resource}\" يتطلب أيضًا منح صلاحية العرض \"{$resource}.view\"",
                    );
                }
            }
        });
    }
}
