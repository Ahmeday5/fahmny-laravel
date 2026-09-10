<?php

declare(strict_types=1);

namespace App\Modules\Auth\Controllers;

use App\Modules\Auth\Requests\LoginRequest;
use App\Modules\Auth\Services\AuthService;
use App\Shared\Controllers\BaseApiController;
use Illuminate\Http\JsonResponse;
use OpenApi\Attributes as OA;

class LoginController extends BaseApiController
{
    public function __construct(
        protected AuthService $auth,
    ) {}

    #[OA\Post(
        path: '/api/auth/login',
        summary: 'Log in',
        tags: ['Auth'],
        requestBody: new OA\RequestBody(
            required: true,
            content: new OA\JsonContent(
                required: ['email', 'password'],
                properties: [
                    new OA\Property(property: 'email', type: 'string', format: 'email', example: 'admin@fahmny.test'),
                    new OA\Property(property: 'password', type: 'string', format: 'password', example: 'ChangeMe#2026!'),
                    new OA\Property(property: 'device_name', type: 'string', nullable: true, example: 'chrome-windows'),
                    new OA\Property(property: 'portal', type: 'string', enum: ['public', 'admin'], nullable: true, example: 'public'),
                ],
            ),
        ),
        responses: [
            new OA\Response(response: 200, description: 'Logged in', content: new OA\JsonContent(ref: '#/components/schemas/AuthTokenPairResponse')),
        ],
    )]
    public function __invoke(LoginRequest $request): JsonResponse
    {
        $result = $this->auth->login(
            email: $request->string('email')->toString(),
            password: $request->string('password')->toString(),
            deviceName: $request->string('device_name')->toString() ?: null,
            portal: $request->string('portal')->toString() ?: 'public',
        );

        return $this->success($result->toResponseArray(), message: 'تم تسجيل الدخول بنجاح');
    }
}