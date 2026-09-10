<?php

declare(strict_types=1);

namespace App\Modules\Auth\Controllers;

use App\Modules\Auth\Requests\LogoutRequest;
use App\Modules\Auth\Services\AuthService;
use App\Shared\Controllers\BaseApiController;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use OpenApi\Attributes as OA;

class LogoutController extends BaseApiController
{
    public function __construct(
        protected AuthService $auth,
    ) {}

    /**
     * End the current session only (this access token, and the one
     * refresh token the client hands back with it).
     */
    #[OA\Post(
        path: '/api/auth/logout',
        summary: 'Log out',
        security: [['bearerAuth' => []]],
        tags: ['Auth'],
        requestBody: new OA\RequestBody(
            required: false,
            content: new OA\JsonContent(
                properties: [
                    new OA\Property(property: 'refresh_token', type: 'string', nullable: true, example: '9f8e7d6c...'),
                ],
            ),
        ),
        responses: [
            new OA\Response(response: 200, description: 'Logged out', content: new OA\JsonContent(ref: '#/components/schemas/MessageResponse')),
        ],
    )]
    public function logout(LogoutRequest $request): JsonResponse
    {
        $this->auth->logout(
            account: $request->user(),
            plainRefreshToken: $request->string('refresh_token')->toString() ?: null,
        );

        return $this->success(message: 'تم تسجيل الخروج بنجاح');
    }

    /**
     * End every session on every device — every access token and every
     * refresh token this user holds.
     */
    #[OA\Post(
        path: '/api/auth/logout-all',
        summary: 'Log out of every device',
        security: [['bearerAuth' => []]],
        tags: ['Auth'],
        responses: [
            new OA\Response(response: 200, description: 'Logged out everywhere', content: new OA\JsonContent(ref: '#/components/schemas/MessageResponse')),
        ],
    )]
    public function logoutAll(Request $request): JsonResponse
    {
        $this->auth->logoutAll($request->user());

        return $this->success(message: 'تم تسجيل الخروج من كل الأجهزة بنجاح');
    }
}
