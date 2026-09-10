<?php

declare(strict_types=1);

namespace App\Modules\RolesPermissions\Exceptions;

use App\Core\Exceptions\BaseException;
use App\Shared\Enums\ApiStatusCode;

/**
 * Thrown when deleting a permission that is still attached to at least
 * one role. Same reasoning as RoleInUseException: silently stripping a
 * capability out from under every role that grants it is a bigger,
 * less visible action than deleting a permission should be — an admin
 * detaches it from those roles first.
 */
class PermissionInUseException extends BaseException
{
    protected ApiStatusCode $statusCode = ApiStatusCode::Conflict;

    protected string $errorCode = 'permission_in_use';

    protected function defaultMessage(): string
    {
        return 'لا يمكن حذف هذه الصلاحية لأنها مرتبطة بدور واحد أو أكثر، يرجى إزالتها من هذه الأدوار أولاً';
    }
}
