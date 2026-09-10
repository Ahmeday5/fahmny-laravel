<?php

namespace App\Providers;

use App\Modules\Auth\AuthServiceProvider;
use App\Modules\RolesPermissions\RolesPermissionsServiceProvider;
use App\Modules\Users\UsersServiceProvider;
use Illuminate\Support\ServiceProvider;

/**
 * Registers every module's own ServiceProvider.
 *
 * This is the single place that knows the full list of active modules.
 * To disable a module, comment out its line here — nothing else in the
 * framework needs to change.
 */
class ModulesServiceProvider extends ServiceProvider
{
    /**
     * @var array<int, class-string<ServiceProvider>>
     */
    protected array $moduleProviders = [
        AuthServiceProvider::class,
        RolesPermissionsServiceProvider::class,
        UsersServiceProvider::class,
    ];

    public function register(): void
    {
        foreach ($this->moduleProviders as $provider) {
            $this->app->register($provider);
        }
    }
}
