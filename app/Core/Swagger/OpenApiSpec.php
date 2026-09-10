<?php

declare(strict_types=1);

namespace App\Core\Swagger;

use OpenApi\Attributes as OA;

/**
 * Holds the base OpenAPI document metadata (info, servers, and the
 * Bearer auth scheme every protected endpoint references). l5-swagger
 * scans every PHP file under app/ for OpenApi attributes/annotations —
 * this class carries no code, it exists purely as a place to attach the
 * document-level ones that don't belong to any single controller.
 */
#[OA\Info(version: '1.0.0', title: 'Fahmny API')]
#[OA\Server(url: '/', description: 'Current server')]
#[OA\SecurityScheme(
    securityScheme: 'bearerAuth',
    type: 'http',
    scheme: 'bearer',
    bearerFormat: 'Sanctum token',
)]
#[OA\Tag(name: 'Auth')]
#[OA\Tag(name: 'Roles')]
#[OA\Tag(name: 'Permissions')]
#[OA\Tag(name: 'Users')]
class OpenApiSpec
{
    //
}
