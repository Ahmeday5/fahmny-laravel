<?php

declare(strict_types=1);

namespace App\Modules\Users\Exceptions;

use App\Core\Exceptions\BaseException;
use App\Shared\Enums\ApiStatusCode;

/**
 * Thrown when deleting a user (typically a teacher) would orphan
 * records that reference them (courses, bookings, and — as later
 * modules ship — anything else with a foreign key to users). Deleting
 * the account outright would either silently break those records or
 * fail at the database level with an opaque constraint error; this
 * turns it into a clear, expected 409 instead. Deactivating the
 * account (PATCH .../status) remains available as the non-destructive
 * alternative.
 */
class UserInUseException extends BaseException
{
    protected ApiStatusCode $statusCode = ApiStatusCode::Conflict;

    protected string $errorCode = 'user_in_use';

    protected function defaultMessage(): string
    {
        return 'لا يمكن حذف هذا المستخدم لارتباطه ببيانات أخرى (مثل الكورسات أو الحجوزات)، يمكنك تعطيل الحساب بدلاً من ذلك';
    }
}
