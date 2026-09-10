<?php

declare(strict_types=1);

namespace App\Modules\RolesPermissions\Controllers;

use App\Modules\RolesPermissions\Requests\StorePermissionRequest;
use App\Modules\RolesPermissions\Requests\UpdatePermissionRequest;
use App\Modules\RolesPermissions\Resources\PermissionResource;
use App\Modules\RolesPermissions\Services\PermissionService;
use App\Shared\Controllers\BaseApiController;
use Illuminate\Http\JsonResponse;
use OpenApi\Attributes as OA;
use Spatie\Permission\Models\Permission;

class PermissionController extends BaseApiController
{
    public function __construct(
        protected PermissionService $permissions,
    ) {}

    #[OA\Get(
        path: '/api/admin/permissions',
        summary: 'List permissions',
        security: [['bearerAuth' => []]],
        tags: ['Permissions'],
        responses: [
            new OA\Response(response: 200, description: 'OK', content: new OA\JsonContent(ref: '#/components/schemas/PermissionListResponse')),
        ],
    )]
    public function index(): JsonResponse
    {
        return $this->success(PermissionResource::collection($this->permissions->list()));
    }

    #[OA\Get(
        path: '/api/admin/permissions/{permission}',
        summary: 'Get a permission',
        security: [['bearerAuth' => []]],
        tags: ['Permissions'],
        parameters: [new OA\Parameter(name: 'permission', in: 'path', required: true, schema: new OA\Schema(type: 'integer'), example: 1)],
        responses: [
            new OA\Response(response: 200, description: 'OK', content: new OA\JsonContent(ref: '#/components/schemas/PermissionResponse')),
        ],
    )]
    public function show(int $id): JsonResponse
    {
        return $this->success(new PermissionResource($this->permissions->find($id)));
    }

    #[OA\Post(
        path: '/api/admin/permissions',
        summary: 'Create a permission',
        security: [['bearerAuth' => []]],
        tags: ['Permissions'],
        requestBody: new OA\RequestBody(
            required: true,
            content: new OA\JsonContent(
                required: ['name'],
                properties: [new OA\Property(property: 'name', type: 'string', example: 'exams.view')],
            ),
        ),
        responses: [
            new OA\Response(response: 201, description: 'Created', content: new OA\JsonContent(ref: '#/components/schemas/PermissionResponse')),
        ],
    )]
    public function store(StorePermissionRequest $request): JsonResponse
    {
        $permission = $this->permissions->create($request->string('name')->toString());

        return $this->created(new PermissionResource($permission));
    }

    #[OA\Put(
        path: '/api/admin/permissions/{permission}',
        summary: 'Rename a permission',
        security: [['bearerAuth' => []]],
        tags: ['Permissions'],
        parameters: [new OA\Parameter(name: 'permission', in: 'path', required: true, schema: new OA\Schema(type: 'integer'), example: 6)],
        requestBody: new OA\RequestBody(
            required: true,
            content: new OA\JsonContent(
                required: ['name'],
                properties: [new OA\Property(property: 'name', type: 'string', example: 'exams.view')],
            ),
        ),
        responses: [
            new OA\Response(response: 200, description: 'Updated', content: new OA\JsonContent(ref: '#/components/schemas/PermissionResponse')),
        ],
    )]
    public function update(UpdatePermissionRequest $request, Permission $permission): JsonResponse
    {
        $updated = $this->permissions->update($permission, $request->string('name')->toString());

        return $this->success(new PermissionResource($updated), message: 'تم تحديث الصلاحية بنجاح');
    }

    #[OA\Delete(
        path: '/api/admin/permissions/{permission}',
        summary: 'Delete a permission',
        security: [['bearerAuth' => []]],
        tags: ['Permissions'],
        parameters: [new OA\Parameter(name: 'permission', in: 'path', required: true, schema: new OA\Schema(type: 'integer'), example: 6)],
        responses: [
            new OA\Response(response: 200, description: 'Deleted', content: new OA\JsonContent(ref: '#/components/schemas/MessageResponse')),
        ],
    )]
    public function destroy(Permission $permission): JsonResponse
    {
        $this->permissions->delete($permission);

        return $this->success(message: 'تم حذف الصلاحية بنجاح');
    }
}
