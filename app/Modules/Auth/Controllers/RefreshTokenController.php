<?php

declare(strict_types=1);

namespace App\Modules\Auth\Controllers;

use App\Modules\Auth\Requests\RefreshTokenRequest;
use App\Modules\Auth\Services\AuthService;
use App\Shared\Controllers\BaseApiController;
use Illuminate\Http\JsonResponse;
use OpenApi\Attributes as OA;

class RefreshTokenController extends BaseApiController
{
    public function __construct(
        protected AuthService $auth,
    ) {}

    #[OA\Post(
        path: '/api/auth/refresh',
        summary: 'Refresh the access token',
        tags: ['Auth'],
        requestBody: new OA\RequestBody(
            required: true,
            content: new OA\JsonContent(
                required: ['refresh_token'],
                properties: [
                    new OA\Property(property: 'refresh_token', type: 'string', example: '9f8e7d6c...'),
                    new OA\Property(property: 'device_name', type: 'string', nullable: true, example: 'chrome-windows'),
                ],
            ),
        ),
        responses: [
            new OA\Response(response: 200, description: 'New tokens issued', content: new OA\JsonContent(ref: '#/components/schemas/AuthTokenPairResponse')),
        ],
    )]
    public function __invoke(RefreshTokenRequest $request): JsonResponse
    {
        $result = $this->auth->refresh(
            plainRefreshToken: $request->string('refresh_token')->toString(),
            deviceName: $request->string('device_name')->toString() ?: null,
        );

        return $this->success($result->toResponseArray(), message: 'تم تجديد الجلسة بنجاح');
    }
}
