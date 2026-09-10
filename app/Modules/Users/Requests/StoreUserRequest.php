<?php

declare(strict_types=1);

namespace App\Modules\Users\Requests;

use App\Shared\Requests\BaseRequest;
use Illuminate\Validation\Rule;
use Illuminate\Validation\Validator;
use Spatie\Permission\Models\Role;

/**
 * Creates a teacher/admin account — never a parent (parents self-register
 * via POST /api/auth/register). "role_id" is deliberately restricted to
 * anything except the "parent" role, enforced here rather than relying
 * on the admin simply not choosing it.
 *
 * Takes role_id (not a role name): a role's name isn't a stable
 * identifier in this platform — an admin can rename or delete roles at
 * runtime via the Roles module — so the frontend's role dropdown keys
 * its options by id (from GET /api/admin/roles) and only displays the
 * name.
 */
class StoreUserRequest extends BaseRequest
{
    /**
     * @return array<string, mixed>
     */
    public function rules(): array
    {
        return [
            'name' => ['required', 'string', 'min:3', 'max:255'],
            'email' => ['required', 'email', 'max:255', 'unique:staff,email'],
            'phone' => ['nullable', 'string', 'regex:/^01[0125][0-9]{8}$/'],
            'role_id' => ['required', 'integer', 'exists:roles,id'],
        ];
    }

    /**
     * @return array<string, string>
     */
    public function messages(): array
    {
        return [
            'phone.regex' => 'رقم الهاتف يجب أن يكون رقم موبايل مصري صحيح (مثال: 01012345678)',
        ];
    }

    public function withValidator(Validator $validator): void
    {
        $validator->after(function (Validator $validator) {
            $roleId = $this->input('role_id');

            if ($roleId && Role::where('id', $roleId)->where('name', 'parent')->exists()) {
                $validator->errors()->add(
                    'role_id',
                    'لا يمكن إنشاء حساب ولي أمر من هنا، حسابات أولياء الأمور تُنشأ عن طريق التسجيل العام في المنصة',
                );
            }
        });
    }
}
