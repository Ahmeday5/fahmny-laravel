<?php

declare(strict_types=1);

namespace App\Core\Swagger;

use OpenApi\Attributes as OA;

/**
 * Reusable request/response shapes, referenced by name from every
 * controller's operation attributes.
 */
#[OA\Schema(
    schema: 'AuthUser',
    properties: [
        new OA\Property(property: 'id', type: 'string', format: 'uuid', example: '9c3e1a2b-6f4d-4a8e-9b7a-2d5f8c1e0a3b'),
        new OA\Property(property: 'name', type: 'string', example: 'Platform Admin'),
        new OA\Property(property: 'email', type: 'string', format: 'email', example: 'admin@fahmny.test'),
        new OA\Property(property: 'phone', type: 'string', nullable: true, example: '01012345678'),
        new OA\Property(property: 'role', type: 'string', example: 'admin'),
        new OA\Property(property: 'is_active', type: 'boolean', example: true),
        new OA\Property(property: 'email_verified_at', type: 'string', format: 'date-time', nullable: true),
        new OA\Property(property: 'last_login_at', type: 'string', format: 'date-time', nullable: true),
        new OA\Property(property: 'created_at', type: 'string', format: 'date-time'),
    ],
)]
#[OA\Schema(
    schema: 'AuthTokenPair',
    properties: [
        new OA\Property(property: 'user', ref: '#/components/schemas/AuthUser'),
        new OA\Property(property: 'access_token', type: 'string', example: '1|abcd1234...'),
        new OA\Property(property: 'refresh_token', type: 'string', example: '9f8e7d6c...'),
        new OA\Property(property: 'token_type', type: 'string', example: 'Bearer'),
        new OA\Property(property: 'expires_in', type: 'integer', example: 900),
        new OA\Property(property: 'expires_at', type: 'string', format: 'date-time', example: '2026-09-08T09:15:00+00:00'),
    ],
)]
#[OA\Schema(
    schema: 'Role',
    properties: [
        new OA\Property(property: 'id', type: 'integer', example: 4),
        new OA\Property(property: 'name', type: 'string', example: 'senior_teacher'),
        new OA\Property(
            property: 'permissions',
            type: 'array',
            items: new OA\Items(type: 'string'),
            example: ['courses-own.view', 'courses-own.update'],
        ),
        new OA\Property(property: 'users_count', type: 'integer', nullable: true, example: 0),
        new OA\Property(property: 'created_at', type: 'string', format: 'date-time'),
    ],
)]
#[OA\Schema(
    schema: 'Permission',
    properties: [
        new OA\Property(property: 'id', type: 'integer', example: 6),
        new OA\Property(property: 'name', type: 'string', example: 'teachers.view'),
        new OA\Property(property: 'roles_count', type: 'integer', nullable: true, example: 2),
        new OA\Property(property: 'created_at', type: 'string', format: 'date-time'),
    ],
)]
#[OA\Schema(
    schema: 'AuthUserResponse',
    properties: [
        new OA\Property(property: 'success', type: 'boolean', example: true),
        new OA\Property(property: 'message', type: 'string', example: 'Request completed successfully.'),
        new OA\Property(property: 'data', ref: '#/components/schemas/AuthUser'),
    ],
)]
#[OA\Schema(
    schema: 'AuthTokenPairResponse',
    properties: [
        new OA\Property(property: 'success', type: 'boolean', example: true),
        new OA\Property(property: 'message', type: 'string', example: 'تم تسجيل الدخول بنجاح'),
        new OA\Property(property: 'data', ref: '#/components/schemas/AuthTokenPair'),
    ],
)]
#[OA\Schema(
    schema: 'RoleResponse',
    properties: [
        new OA\Property(property: 'success', type: 'boolean', example: true),
        new OA\Property(property: 'data', ref: '#/components/schemas/Role'),
    ],
)]
#[OA\Schema(
    schema: 'RoleListResponse',
    properties: [
        new OA\Property(property: 'success', type: 'boolean', example: true),
        new OA\Property(property: 'data', type: 'array', items: new OA\Items(ref: '#/components/schemas/Role')),
    ],
)]
#[OA\Schema(
    schema: 'PermissionResponse',
    properties: [
        new OA\Property(property: 'success', type: 'boolean', example: true),
        new OA\Property(property: 'data', ref: '#/components/schemas/Permission'),
    ],
)]
#[OA\Schema(
    schema: 'PermissionListResponse',
    properties: [
        new OA\Property(property: 'success', type: 'boolean', example: true),
        new OA\Property(property: 'data', type: 'array', items: new OA\Items(ref: '#/components/schemas/Permission')),
    ],
)]
#[OA\Schema(
    schema: 'UserListResponse',
    properties: [
        new OA\Property(property: 'success', type: 'boolean', example: true),
        new OA\Property(property: 'data', type: 'array', items: new OA\Items(ref: '#/components/schemas/AuthUser')),
        new OA\Property(property: 'meta', properties: [
            new OA\Property(property: 'current_page', type: 'integer', example: 1),
            new OA\Property(property: 'per_page', type: 'integer', example: 15),
            new OA\Property(property: 'total', type: 'integer', example: 42),
            new OA\Property(property: 'last_page', type: 'integer', example: 3),
        ], type: 'object'),
    ],
)]
#[OA\Schema(
    schema: 'MessageResponse',
    description: 'A success response with no data — just a message.',
    properties: [
        new OA\Property(property: 'success', type: 'boolean', example: true),
        new OA\Property(property: 'message', type: 'string', example: 'تم تنفيذ العملية بنجاح'),
    ],
)]
class Schemas
{
    //
}
