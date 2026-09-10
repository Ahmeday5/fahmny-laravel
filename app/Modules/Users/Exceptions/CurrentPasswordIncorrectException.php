<?php

declare(strict_types=1);

namespace App\Modules\Users\Exceptions;

use App\Core\Exceptions\BaseException;
use App\Shared\Enums\ApiStatusCode;

/**
 * Thrown when a user tries to change their own password (see
 * UserService::changeOwnPassword()) but the supplied "current_password"
 * doesn't match — proves they still know the old one before letting
 * them set a new one, the same way any account-settings password
 * change works.
 */
class CurrentPasswordIncorrectException extends BaseException
{
    protected ApiStatusCode $statusCode = ApiStatusCode::UnprocessableEntity;

    protected string $errorCode = 'current_password_incorrect';

    protected function defaultMessage(): string
    {
        return 'كلمة المرور الحالية التي أدخلتها غير صحيحة';
    }
}
