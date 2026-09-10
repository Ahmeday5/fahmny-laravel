<?php

declare(strict_types=1);

namespace App\Modules\Users;

use App\Core\Support\ModuleServiceProvider;

/**
 * Boots the Users module: admin-facing CRUD over every account
 * regardless of role (teacher, admin, and — for viewing/editing/
 * deactivating, not creating — parent).
 *
 * Deliberately separate from registration (App\Modules\Auth): a parent
 * account is created by the public, unauthenticated
 * POST /api/auth/register with a self-chosen password; a teacher/admin
 * account is created here, by an already-authenticated admin, with a
 * generated password the platform emails to them. The two flows share
 * no code because they don't share any real logic beyond both ending
 * in a `User` row — conflating them would mean one endpoint juggling
 * two very different authorization and validation stories.
 */
class UsersServiceProvider extends ModuleServiceProvider
{
    protected function modulePath(): string
    {
        return __DIR__;
    }

    protected function moduleName(): string
    {
        return 'Users';
    }

    /**
     * @var array<int, string>
     */
    protected array $permissions = [
        'users.view', 'users.create', 'users.update', 'users.delete',
    ];
}
