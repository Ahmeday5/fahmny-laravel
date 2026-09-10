<?php

declare(strict_types=1);

namespace App\Modules\Auth;

use App\Core\Support\ModuleServiceProvider;

/**
 * Boots the Auth module: registration, login, logout, token refresh,
 * email verification, and password reset for every account type
 * (parent, teacher, admin).
 *
 * Route registration, migration loading, and policy binding are all
 * handled by the parent `ModuleServiceProvider` — this class only has to
 * declare what the module has, not how to wire it in.
 */
class AuthServiceProvider extends ModuleServiceProvider
{
    protected function modulePath(): string
    {
        return __DIR__;
    }

    protected function moduleName(): string
    {
        return 'Auth';
    }

    /**
     * Permission names this module defines. Populated once the module's
     * own authorization rules (e.g. managing other users' sessions) are
     * implemented — registration/login themselves need no permission,
     * since every guest can reach them.
     *
     * @var array<int, string>
     */
    protected array $permissions = [
        //
    ];
}
