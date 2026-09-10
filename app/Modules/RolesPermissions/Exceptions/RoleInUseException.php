<?php

declare(strict_types=1);

namespace App\Modules\RolesPermissions\Exceptions;

use App\Core\Exceptions\BaseException;
use App\Shared\Enums\ApiStatusCode;

/**
 * Thrown when deleting a role that is still assigned to at least one
 * user. Deleting it out from under them would silently strip their
 * access — an admin has to reassign those users to a different role
 * first, an explicit action rather than an implicit side effect of
 * deleting the role.
 */
class RoleInUseException extends BaseException
{
    protected ApiStatusCode $statusCode = ApiStatusCode::Conflict;

    protected string $errorCode = 'role_in_use';

    protected function defaultMessage(): string
    {
        return 'لا يمكن حذف هذا الدور لأنه مرتبط بمستخدم واحد أو أكثر، يرجى نقلهم إلى دور آخر أولاً';
    }
}
