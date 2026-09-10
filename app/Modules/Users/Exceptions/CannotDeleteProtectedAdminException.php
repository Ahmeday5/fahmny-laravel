<?php

declare(strict_types=1);

namespace App\Modules\Users\Exceptions;

use App\Core\Exceptions\BaseException;
use App\Shared\Enums\ApiStatusCode;

/**
 * Thrown when an admin attempts to delete the one account seeded by
 * App\Modules\Auth\Database\Seeders\AdminUserSeeder (identified by
 * config('admin.seed_email'), not by id — see UserService::isProtectedAdmin()).
 * That account is the platform's last-resort way back in if every other
 * admin is ever deleted or locked out, so it is the one user nobody —
 * not even another admin — can delete. A different admin account,
 * created later through this same module, is deletable like any other
 * user.
 */
class CannotDeleteProtectedAdminException extends BaseException
{
    protected ApiStatusCode $statusCode = ApiStatusCode::Forbidden;

    protected string $errorCode = 'cannot_delete_protected_admin';

    protected function defaultMessage(): string
    {
        return 'هذا الحساب هو حساب المشرف الأساسي للمنصة ولا يمكن حذفه';
    }
}
