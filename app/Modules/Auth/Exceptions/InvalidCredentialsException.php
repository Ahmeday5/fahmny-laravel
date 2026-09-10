<?php

declare(strict_types=1);

namespace App\Modules\Auth\Exceptions;

use App\Core\Exceptions\BaseException;
use App\Shared\Enums\ApiStatusCode;

/**
 * Thrown when login fails — wrong email, wrong password, or a deactivated
 * account. Deliberately used for all three cases: a different message per
 * case would let a caller enumerate which emails are registered (see the
 * Login phase of the auth roadmap for why that's avoided).
 */
class InvalidCredentialsException extends BaseException
{
    protected ApiStatusCode $statusCode = ApiStatusCode::UnprocessableEntity;

    protected string $errorCode = 'invalid_credentials';

    protected function defaultMessage(): string
    {
        return 'البريد الإلكتروني أو كلمة المرور غير صحيحة';
    }
}