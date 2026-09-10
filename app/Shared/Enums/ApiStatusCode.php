<?php

declare(strict_types=1);

namespace App\Shared\Enums;

/**
 * The complete set of HTTP status codes the API is allowed to return.
 *
 * Centralizing this stops magic numbers (`200`, `404`, `422`, ...) from
 * being scattered and re-typed across every controller and exception in
 * every module.
 */
enum ApiStatusCode: int
{
    case Ok = 200;
    case Created = 201;
    case NoContent = 204;
    case BadRequest = 400;
    case Unauthorized = 401;
    case Forbidden = 403;
    case NotFound = 404;
    case Conflict = 409;
    case UnprocessableEntity = 422;
    case TooManyRequests = 429;
    case InternalServerError = 500;
}
