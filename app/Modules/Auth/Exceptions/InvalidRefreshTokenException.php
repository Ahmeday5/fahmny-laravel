<?php

declare(strict_types=1);

namespace App\Modules\Auth\Exceptions;

use App\Core\Exceptions\BaseException;
use App\Shared\Enums\ApiStatusCode;

/**
 * Thrown when a refresh token doesn't exist at all, or exists but has
 * expired naturally. Distinct from RefreshTokenReuseException — that one
 * means "this token was already used once" (a theft signal); this one
 * means "this token was never valid to begin with, or its 30 days are
 * simply up" (an ordinary, expected outcome — the client just needs a
 * fresh login).
 */
class InvalidRefreshTokenException extends BaseException
{
    protected ApiStatusCode $statusCode = ApiStatusCode::Unauthorized;

    protected string $errorCode = 'invalid_refresh_token';

    protected function defaultMessage(): string
    {
        return 'انتهت صلاحية الجلسة، يرجى تسجيل الدخول مرة أخرى';
    }
}
