<?php

declare(strict_types=1);

use App\Modules\RolesPermissions\Controllers\PermissionController;
use App\Modules\RolesPermissions\Controllers\RoleController;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Roles & Permissions Module API Routes
|--------------------------------------------------------------------------
|
| Loaded under "/api/admin" — every route here requires a valid access
| token (auth:api). Authorization beyond that is per-action, not one
| blanket permission for the whole module: each route requires either
| the "admin" role, or the ONE specific CRUD permission that matches
| what it does (role_or_permission — a Spatie middleware aliased in
| bootstrap/app.php). That "OR" is deliberate: an account with the admin
| role always passes (whatever permissions it holds), and separately,
| any account holding that specific permission passes too, even under a
| role that isn't literally named "admin" — e.g. a future "Support"
| role granted just "roles.view" so it can see roles without being able
| to change any of them.
|
| "auth:api" (not "auth:sanctum"): see the comment in
| App\Modules\Auth\Routes\api.php's logout group for why the guard name
| passed to auth: must match config/auth.php's guard name ("api").
|
*/

Route::middleware('auth:api')->prefix('admin')->group(function () {
    Route::middleware('role_or_permission:admin|roles.view')->group(function () {
        Route::get('roles', [RoleController::class, 'index'])->name('roles.index');
        Route::get('roles/{role}', [RoleController::class, 'show'])->name('roles.show');
    });
    Route::middleware('role_or_permission:admin|roles.create')
        ->post('roles', [RoleController::class, 'store'])->name('roles.store');
    Route::middleware('role_or_permission:admin|roles.update')
        ->match(['put', 'patch'], 'roles/{role}', [RoleController::class, 'update'])->name('roles.update');
    Route::middleware('role_or_permission:admin|roles.delete')
        ->delete('roles/{role}', [RoleController::class, 'destroy'])->name('roles.destroy');

    Route::middleware('role_or_permission:admin|permissions.view')->group(function () {
        Route::get('permissions', [PermissionController::class, 'index'])->name('permissions.index');
        Route::get('permissions/{permission}', [PermissionController::class, 'show'])->name('permissions.show');
    });
    Route::middleware('role_or_permission:admin|permissions.create')
        ->post('permissions', [PermissionController::class, 'store'])->name('permissions.store');
    Route::middleware('role_or_permission:admin|permissions.update')
        ->match(['put', 'patch'], 'permissions/{permission}', [PermissionController::class, 'update'])->name('permissions.update');
    Route::middleware('role_or_permission:admin|permissions.delete')
        ->delete('permissions/{permission}', [PermissionController::class, 'destroy'])->name('permissions.destroy');
});
