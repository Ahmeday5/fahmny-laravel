<?php

declare(strict_types=1);

namespace App\Modules\Users\Controllers;

use App\Modules\Users\Requests\ChangeOwnPasswordRequest;
use App\Modules\Users\Services\UserService;
use App\Shared\Controllers\BaseApiController;
use Illuminate\Http\JsonResponse;
use OpenApi\Attributes as OA;

/**
 * "Me"-scoped actions — anything a logged-in user does to their own
 * account, as opposed to UserController's admin-facing CRUD over any
 * account. No {user} path parameter here on purpose: the target is
 * always the authenticated caller, never an id someone else supplies.
 */
class ProfileController extends BaseApiController
{
    public function __construct(
        protected UserService $users,
    ) {}

    #[OA\Patch(
        path: '/api/users/me/password',
        summary: 'Change my own password',
        description: 'For any logged-in user (parent, teacher, admin, or a custom staff role) who remembers their current password and wants to change it — no admin involvement. Requires current_password to prove it. Ends every OTHER session this user holds; the session making this request stays logged in.',
        security: [['bearerAuth' => []]],
        tags: ['Users'],
        requestBody: new OA\RequestBody(
            required: true,
            content: new OA\JsonContent(
                required: ['current_password', 'password', 'password_confirmation'],
                properties: [
                    new OA\Property(property: 'current_password', type: 'string', format: 'password'),
                    new OA\Property(property: 'password', type: 'string', format: 'password', minLength: 8),
                    new OA\Property(property: 'password_confirmation', type: 'string', format: 'password'),
                ],
            ),
        ),
        responses: [
            new OA\Response(response: 200, description: 'Password changed', content: new OA\JsonContent(ref: '#/components/schemas/MessageResponse')),
        ],
    )]
    public function changePassword(ChangeOwnPasswordRequest $request): JsonResponse
    {
        $this->users->changeOwnPassword(
            account: $request->user(),
            currentPassword: $request->string('current_password')->toString(),
            newPassword: $request->string('password')->toString(),
        );

        return $this->success(message: 'تم تغيير كلمة المرور بنجاح');
    }
}
