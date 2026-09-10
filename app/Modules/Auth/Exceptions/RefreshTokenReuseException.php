<?php

declare(strict_types=1);

namespace App\Modules\Auth\Exceptions;

use App\Core\Exceptions\BaseException;
use App\Shared\Enums\ApiStatusCode;

/**
 * Thrown when an already-revoked refresh token is presented again.
 *
 * A refresh token is revoked the instant it is used (rotation — see
 * RefreshTokenService). A legitimate client never has a reason to send
 * the same one twice: it always switches to the new one it was just
 * given. A second use of the old value therefore means two different
 * parties are holding it — the real owner and whoever else copied it —
 * which is a theft signal, not a routine error. AuthService::refresh()
 * reacts by revoking every refresh token the user holds, on every
 * device, forcing a fresh login everywhere.
 */
class RefreshTokenReuseException extends BaseException
{
    protected ApiStatusCode $statusCode = ApiStatusCode::Unauthorized;

    protected string $errorCode = 'refresh_token_reused';

    protected bool $shouldReport = true;

    protected function defaultMessage(): string
    {
        return 'انتهت صلاحية الجلسة لأسباب أمنية، يرجى تسجيل الدخول مرة أخرى';
    }
}
