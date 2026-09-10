<?php

namespace App\Core\Support;

use Illuminate\Support\Facades\Event;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\Facades\Route;
use Illuminate\Support\ServiceProvider;

/**
 * Base provider every module's ServiceProvider extends.
 *
 * A module declares what it has (routes, policies, observers, translations)
 * by overriding the relevant property/method below. Anything a module
 * doesn't use is simply left at its default (empty) and skipped.
 */
abstract class ModuleServiceProvider extends ServiceProvider
{
    /**
     * Absolute path to the module's root directory.
     */
    abstract protected function modulePath(): string;

    /**
     * The module's short name, e.g. "User", "Catalog".
     */
    abstract protected function moduleName(): string;

    /**
     * Policies for this module, [Model::class => Policy::class].
     *
     * @var array<class-string, class-string>
     */
    protected array $policies = [];

    /**
     * The permission names this module defines (e.g. "orders.view",
     * "orders.cancel"), for documentation and for referencing in this
     * module's own routes/policies via Spatie's `role`/`permission`
     * middleware or `$user->can()`.
     *
     * This list is declarative only — it does not persist anything to
     * the database. Actual `Permission` rows are created by a seeder,
     * not at application boot, so booting the app never has a side
     * effect on permission data.
     *
     * @var array<int, string>
     */
    protected array $permissions = [];

    /**
     * Observers for this module, [Model::class => Observer::class].
     *
     * @var array<class-string, class-string>
     */
    protected array $observers = [];

    /**
     * Event => listeners map for this module.
     *
     * @var array<class-string, array<int, class-string>>
     */
    protected array $listen = [];

    public function register(): void
    {
        //
    }

    /**
     * The permission names this module declares. A future permissions
     * seeder calls this on every registered module provider to build the
     * full list of permissions to create, without each module needing
     * its own separate seeder.
     *
     * @return array<int, string>
     */
    public function permissions(): array
    {
        return $this->permissions;
    }

    public function boot(): void
    {
        $this->registerRoutes();
        $this->registerPolicies();
        $this->registerObservers();
        $this->registerEvents();
        $this->registerTranslations();
        $this->registerMigrations();
    }

    /**
     * Load the module's web/api route files, if present.
     */
    protected function registerRoutes(): void
    {
        $routesPath = $this->modulePath().'/Routes';

        if (is_file($routesPath.'/web.php')) {
            Route::middleware('web')->group($routesPath.'/web.php');
        }

        if (is_file($routesPath.'/api.php')) {
            Route::middleware('api')
                ->prefix('api')
                ->group($routesPath.'/api.php');
        }
    }

    /**
     * Register the module's policies against the Gate.
     */
    protected function registerPolicies(): void
    {
        foreach ($this->policies as $model => $policy) {
            Gate::policy($model, $policy);
        }
    }

    /**
     * Register the module's model observers.
     */
    protected function registerObservers(): void
    {
        foreach ($this->observers as $model => $observer) {
            $model::observe($observer);
        }
    }

    /**
     * Register the module's event => listener bindings.
     */
    protected function registerEvents(): void
    {
        foreach ($this->listen as $event => $listeners) {
            foreach ($listeners as $listener) {
                Event::listen($event, $listener);
            }
        }
    }

    /**
     * Load the module's translation files, if present.
     */
    protected function registerTranslations(): void
    {
        $langPath = $this->modulePath().'/Resources/lang';

        if (is_dir($langPath)) {
            $this->loadTranslationsFrom($langPath, strtolower($this->moduleName()));
        }
    }

    /**
     * Load the module's migrations, if present.
     */
    protected function registerMigrations(): void
    {
        $migrationsPath = $this->modulePath().'/Database/Migrations';

        if (is_dir($migrationsPath)) {
            $this->loadMigrationsFrom($migrationsPath);
        }
    }
}
