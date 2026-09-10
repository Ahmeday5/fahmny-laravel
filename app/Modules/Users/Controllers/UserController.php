<?php

declare(strict_types=1);

namespace App\Modules\Users\Controllers;

use App\Models\Staff;
use App\Modules\Auth\Resources\UserResource;
use App\Modules\Users\Requests\ListUsersRequest;
use App\Modules\Users\Requests\ResetUserPasswordRequest;
use App\Modules\Users\Requests\StoreUserRequest;
use App\Modules\Users\Requests\UpdateUserRequest;
use App\Modules\Users\Requests\UpdateUserStatusRequest;
use App\Modules\Users\Services\UserService;
use App\Shared\Controllers\BaseApiController;
use Illuminate\Http\JsonResponse;
use OpenApi\Attributes as OA;

class UserController extends BaseApiController
{
    public function __construct(
        protected UserService $users,
    ) {}

    #[OA\Get(
        path: '/api/admin/users',
        summary: 'List users',
        description: '"role_id" is a role\'s id (see GET /api/admin/roles), not its name — a role can be renamed or deleted at runtime, so it isn\'t a stable filter key. "search" is one field matched against name, email, and phone together, not a separate parameter per column.',
        security: [['bearerAuth' => []]],
        tags: ['Users'],
        parameters: [
            new OA\Parameter(name: 'role_id', in: 'query', required: false, schema: new OA\Schema(type: 'integer'), example: 2),
            new OA\Parameter(name: 'search', in: 'query', required: false, schema: new OA\Schema(type: 'string'), example: '0109', description: 'Matches name, email, or phone.'),
            new OA\Parameter(name: 'is_active', in: 'query', required: false, schema: new OA\Schema(type: 'boolean'), example: true),
            new OA\Parameter(name: 'page', in: 'query', required: false, schema: new OA\Schema(type: 'integer'), example: 1),
            new OA\Parameter(name: 'per_page', in: 'query', required: false, schema: new OA\Schema(type: 'integer'), example: 20, description: 'Default 15, capped at 100.'),
        ],
        responses: [
            new OA\Response(response: 200, description: 'OK', content: new OA\JsonContent(ref: '#/components/schemas/UserListResponse')),
        ],
    )]
    public function index(ListUsersRequest $request): JsonResponse
    {
        $users = $this->users->list(
            roleId: $request->integer('role_id') ?: null,
            search: $request->string('search')->toString() ?: null,
            isActive: $request->has('is_active') ? $request->boolean('is_active') : null,
            perPage: $request->integer('per_page') ?: null,
        );

        return $this->success(UserResource::collection($users));
    }

    #[OA\Get(
        path: '/api/admin/users/{user}',
        summary: 'Get a user',
        security: [['bearerAuth' => []]],
        tags: ['Users'],
        parameters: [new OA\Parameter(name: 'user', in: 'path', required: true, schema: new OA\Schema(type: 'string', format: 'uuid'), example: '9c3e1a2b-6f4d-4a8e-9b7a-2d5f8c1e0a3b')],
        responses: [
            new OA\Response(response: 200, description: 'OK', content: new OA\JsonContent(ref: '#/components/schemas/AuthUserResponse')),
        ],
    )]
    public function show(string $id): JsonResponse
    {
        return $this->success(new UserResource($this->users->find($id)));
    }

    #[OA\Post(
        path: '/api/admin/users',
        summary: 'Create a teacher/admin account',
        description: '"role_id" is a role\'s id (see GET /api/admin/roles), not its name.',
        security: [['bearerAuth' => []]],
        tags: ['Users'],
        requestBody: new OA\RequestBody(
            required: true,
            content: new OA\JsonContent(
                required: ['name', 'email', 'role_id'],
                properties: [
                    new OA\Property(property: 'name', type: 'string', example: 'Mona Youssef'),
                    new OA\Property(property: 'email', type: 'string', format: 'email', example: 'mona@fahmny.test'),
                    new OA\Property(property: 'phone', type: 'string', nullable: true, example: '01098765432'),
                    new OA\Property(property: 'role_id', type: 'integer', example: 2),
                ],
            ),
        ),
        responses: [
            new OA\Response(response: 201, description: 'Created', content: new OA\JsonContent(ref: '#/components/schemas/AuthUserResponse')),
        ],
    )]
    public function store(StoreUserRequest $request): JsonResponse
    {
        $user = $this->users->create(
            name: $request->string('name')->toString(),
            email: $request->string('email')->toString(),
            phone: $request->string('phone')->toString() ?: null,
            roleId: $request->integer('role_id'),
        );

        return $this->created(new UserResource($user));
    }

    #[OA\Put(
        path: '/api/admin/users/{user}',
        summary: 'Update a user',
        description: '"role_id" is a role\'s id (see GET /api/admin/roles), not its name.',
        security: [['bearerAuth' => []]],
        tags: ['Users'],
        parameters: [new OA\Parameter(name: 'user', in: 'path', required: true, schema: new OA\Schema(type: 'string', format: 'uuid'), example: '9c3e1a2b-6f4d-4a8e-9b7a-2d5f8c1e0a3b')],
        requestBody: new OA\RequestBody(
            content: new OA\JsonContent(
                properties: [
                    new OA\Property(property: 'name', type: 'string', nullable: true, example: 'Mona Youssef'),
                    new OA\Property(property: 'email', type: 'string', format: 'email', nullable: true, example: 'mona.y@fahmny.test'),
                    new OA\Property(property: 'phone', type: 'string', nullable: true, example: '01098765432'),
                    new OA\Property(property: 'role_id', type: 'integer', nullable: true, example: 3),
                ],
            ),
        ),
        responses: [
            new OA\Response(response: 200, description: 'Updated', content: new OA\JsonContent(ref: '#/components/schemas/AuthUserResponse')),
        ],
    )]
    public function update(UpdateUserRequest $request, Staff $user): JsonResponse
    {
        $attributes = $request->only(['name', 'email', 'phone']);
        $attributes = array_filter($attributes, fn ($key) => $request->has($key), ARRAY_FILTER_USE_KEY);

        $updated = $this->users->update(
            staff: $user,
            attributes: $attributes,
            roleId: $request->has('role_id') ? $request->integer('role_id') : null,
        );

        return $this->success(new UserResource($updated), message: 'تم تحديث المستخدم بنجاح');
    }

    #[OA\Patch(
        path: '/api/admin/users/{user}/status',
        summary: 'Activate/deactivate a user',
        security: [['bearerAuth' => []]],
        tags: ['Users'],
        parameters: [new OA\Parameter(name: 'user', in: 'path', required: true, schema: new OA\Schema(type: 'string', format: 'uuid'), example: '9c3e1a2b-6f4d-4a8e-9b7a-2d5f8c1e0a3b')],
        requestBody: new OA\RequestBody(
            required: true,
            content: new OA\JsonContent(
                required: ['is_active'],
                properties: [new OA\Property(property: 'is_active', type: 'boolean', example: false)],
            ),
        ),
        responses: [
            new OA\Response(response: 200, description: 'Updated', content: new OA\JsonContent(ref: '#/components/schemas/AuthUserResponse')),
        ],
    )]
    public function updateStatus(UpdateUserStatusRequest $request, Staff $user): JsonResponse
    {
        $updated = $this->users->setActive($user, $request->boolean('is_active'));

        $message = $updated->is_active ? 'تم تفعيل الحساب بنجاح' : 'تم تعطيل الحساب بنجاح';

        return $this->success(new UserResource($updated), message: $message);
    }

    #[OA\Post(
        path: '/api/admin/users/{user}/reset-password',
        summary: 'Reset a user\'s password (admin-triggered)',
        description: 'For a user who forgot their password and can\'t log in to change it themselves. No fields in the body — the system generates a new password and emails it to the account owner directly; the admin never sees it. Ends every session the user currently holds.',
        security: [['bearerAuth' => []]],
        tags: ['Users'],
        parameters: [new OA\Parameter(name: 'user', in: 'path', required: true, schema: new OA\Schema(type: 'string', format: 'uuid'), example: '9c3e1a2b-6f4d-4a8e-9b7a-2d5f8c1e0a3b')],
        responses: [
            new OA\Response(response: 200, description: 'Password reset', content: new OA\JsonContent(ref: '#/components/schemas/AuthUserResponse')),
        ],
    )]
    public function resetPassword(ResetUserPasswordRequest $request, Staff $user): JsonResponse
    {
        $updated = $this->users->resetPassword($user);

        return $this->success(new UserResource($updated), message: 'تم إعادة تعيين كلمة المرور وإرسالها للمستخدم بنجاح');
    }

    #[OA\Delete(
        path: '/api/admin/users/{user}',
        summary: 'Delete a user',
        security: [['bearerAuth' => []]],
        tags: ['Users'],
        parameters: [new OA\Parameter(name: 'user', in: 'path', required: true, schema: new OA\Schema(type: 'string', format: 'uuid'), example: '9c3e1a2b-6f4d-4a8e-9b7a-2d5f8c1e0a3b')],
        responses: [
            new OA\Response(response: 200, description: 'Deleted', content: new OA\JsonContent(ref: '#/components/schemas/MessageResponse')),
        ],
    )]
    public function destroy(Staff $user): JsonResponse
    {
        $this->users->delete($user);

        return $this->success(message: 'تم حذف المستخدم بنجاح');
    }
}
