<?php

declare(strict_types=1);

namespace App\Modules\RolesPermissions\Controllers;

use App\Modules\RolesPermissions\Requests\StoreRoleRequest;
use App\Modules\RolesPermissions\Requests\UpdateRoleRequest;
use App\Modules\RolesPermissions\Resources\RoleResource;
use App\Modules\RolesPermissions\Services\RoleService;
use App\Shared\Controllers\BaseApiController;
use Illuminate\Http\JsonResponse;
use OpenApi\Attributes as OA;
use Spatie\Permission\Models\Role;

class RoleController extends BaseApiController
{
    public function __construct(
        protected RoleService $roles,
    ) {}

    #[OA\Get(
        path: '/api/admin/roles',
        summary: 'List roles',
        security: [['bearerAuth' => []]],
        tags: ['Roles'],
        responses: [
            new OA\Response(response: 200, description: 'OK', content: new OA\JsonContent(ref: '#/components/schemas/RoleListResponse')),
        ],
    )]
    public function index(): JsonResponse
    {
        return $this->success(RoleResource::collection($this->roles->list()));
    }

    #[OA\Get(
        path: '/api/admin/roles/{role}',
        summary: 'Get a role',
        security: [['bearerAuth' => []]],
        tags: ['Roles'],
        parameters: [new OA\Parameter(name: 'role', in: 'path', required: true, schema: new OA\Schema(type: 'integer'), example: 1)],
        responses: [
            new OA\Response(response: 200, description: 'OK', content: new OA\JsonContent(ref: '#/components/schemas/RoleResponse')),
        ],
    )]
    public function show(int $id): JsonResponse
    {
        return $this->success(new RoleResource($this->roles->find($id)));
    }

    #[OA\Post(
        path: '/api/admin/roles',
        summary: 'Create a role',
        security: [['bearerAuth' => []]],
        tags: ['Roles'],
        requestBody: new OA\RequestBody(
            required: true,
            content: new OA\JsonContent(
                required: ['name'],
                properties: [
                    new OA\Property(property: 'name', type: 'string', example: 'senior_teacher'),
                    new OA\Property(
                        property: 'permissions',
                        type: 'array',
                        items: new OA\Items(type: 'string'),
                        example: ['teachers.view', 'teachers.update'],
                    ),
                ],
            ),
        ),
        responses: [
            new OA\Response(response: 201, description: 'Created', content: new OA\JsonContent(ref: '#/components/schemas/RoleResponse')),
        ],
    )]
    public function store(StoreRoleRequest $request): JsonResponse
    {
        $role = $this->roles->create(
            name: $request->string('name')->toString(),
            permissionNames: $request->input('permissions', []),
        );

        return $this->created(new RoleResource($role));
    }

    #[OA\Put(
        path: '/api/admin/roles/{role}',
        summary: 'Update a role',
        security: [['bearerAuth' => []]],
        tags: ['Roles'],
        parameters: [new OA\Parameter(name: 'role', in: 'path', required: true, schema: new OA\Schema(type: 'integer'), example: 1)],
        requestBody: new OA\RequestBody(
            content: new OA\JsonContent(
                properties: [
                    new OA\Property(property: 'name', type: 'string', nullable: true, example: 'senior_teacher_v2'),
                    new OA\Property(property: 'permissions', type: 'array', items: new OA\Items(type: 'string'), nullable: true, example: ['teachers.view']),
                ],
            ),
        ),
        responses: [
            new OA\Response(response: 200, description: 'Updated', content: new OA\JsonContent(ref: '#/components/schemas/RoleResponse')),
        ],
    )]
    public function update(UpdateRoleRequest $request, Role $role): JsonResponse
    {
        $updated = $this->roles->update(
            role: $role,
            name: $request->has('name') ? $request->string('name')->toString() : null,
            permissionNames: $request->has('permissions') ? $request->input('permissions') : null,
        );

        return $this->success(new RoleResource($updated), message: 'تم تحديث الدور بنجاح');
    }

    #[OA\Delete(
        path: '/api/admin/roles/{role}',
        summary: 'Delete a role',
        security: [['bearerAuth' => []]],
        tags: ['Roles'],
        parameters: [new OA\Parameter(name: 'role', in: 'path', required: true, schema: new OA\Schema(type: 'integer'), example: 4)],
        responses: [
            new OA\Response(response: 200, description: 'Deleted', content: new OA\JsonContent(ref: '#/components/schemas/MessageResponse')),
        ],
    )]
    public function destroy(Role $role): JsonResponse
    {
        $this->roles->delete($role);

        return $this->success(message: 'تم حذف الدور بنجاح');
    }
}
