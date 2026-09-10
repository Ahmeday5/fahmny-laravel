<?php

declare(strict_types=1);

namespace App\Modules\Auth\Controllers;

use App\Modules\Auth\Requests\RegisterRequest;
use App\Modules\Auth\Services\AuthService;
use App\Shared\Controllers\BaseApiController;
use App\Shared\Enums\ApiStatusCode;
use Illuminate\Http\JsonResponse;
use OpenApi\Attributes as OA;

class RegisterController extends BaseApiController
{
    public function __construct(
        protected AuthService $auth,
    ) {}

    #[OA\Post(
        path: '/api/auth/register',
        summary: 'Register a parent account',
        tags: ['Auth'],
        requestBody: new OA\RequestBody(
            required: true,
            content: new OA\JsonContent(
                required: ['name', 'phone', 'email', 'password', 'password_confirmation', 'agree_to_terms'],
                properties: [
                    new OA\Property(property: 'name', type: 'string', minLength: 3, example: 'Ahmed Ali'),
                    new OA\Property(property: 'phone', type: 'string', example: '01012345678'),
                    new OA\Property(property: 'email', type: 'string', format: 'email', example: 'parent@example.com'),
                    new OA\Property(property: 'password', type: 'string', format: 'password', minLength: 8, example: 'Secret123'),
                    new OA\Property(property: 'password_confirmation', type: 'string', format: 'password', example: 'Secret123'),
                    new OA\Property(property: 'agree_to_terms', type: 'boolean', example: true),
                    new OA\Property(property: 'device_name', type: 'string', nullable: true, example: 'chrome-windows'),
                ],
            ),
        ),
        responses: [
            new OA\Response(response: 201, description: 'Registered', content: new OA\JsonContent(ref: '#/components/schemas/AuthTokenPairResponse')),
        ],
    )]
    public function __invoke(RegisterRequest $request): JsonResponse
    {
        $result = $this->auth->register(
            name: $request->string('name')->toString(),
            phone: $request->string('phone')->toString(),
            email: $request->string('email')->toString(),
            password: $request->string('password')->toString(),
            deviceName: $request->string('device_name')->toString() ?: null,
        );

        return $this->success(
            $result->toResponseArray(),
            message: 'تم إنشاء الحساب بنجاح',
            status: ApiStatusCode::Created,
        );
    }
}
