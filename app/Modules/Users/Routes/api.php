<?php

declare(strict_types=1);

use App\Modules\Users\Controllers\ProfileController;
use App\Modules\Users\Controllers\UserController;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Users Module API Routes
|--------------------------------------------------------------------------
|
| Loaded under "/api/admin" — every route requires a valid access token
| (auth:api) plus either the "admin" role or the specific users.*
| permission that matches the action (role_or_permission).
|
| One set of endpoints for every account regardless of role — a parent
| who self-registered and a teacher/admin an admin created both live
| here for viewing/editing/deactivating. The one exception is creation:
| StoreUserRequest refuses "role": "parent", since a parent is only ever
| created via the public POST /api/auth/register.
|
*/

Route::middleware('auth:api')->prefix('admin')->group(function () {
    Route::middleware('role_or_permission:admin|users.view')->group(function () {
        Route::get('users', [UserController::class, 'index'])->name('users.index');
        Route::get('users/{user}', [UserController::class, 'show'])->name('users.show');
    });
    Route::middleware('role_or_permission:admin|users.create')
        ->post('users', [UserController::class, 'store'])->name('users.store');
    Route::middleware('role_or_permission:admin|users.update')->group(function () {
        Route::match(['put', 'patch'], 'users/{user}', [UserController::class, 'update'])->name('users.update');
        Route::patch('users/{user}/status', [UserController::class, 'updateStatus'])->name('users.status');
        Route::post('users/{user}/reset-password', [UserController::class, 'resetPassword'])->name('users.reset-password');
    });
    Route::middleware('role_or_permission:admin|users.delete')
        ->delete('users/{user}', [UserController::class, 'destroy'])->name('users.destroy');
});

/*
| "Me"-scoped: any authenticated account — staff or parent — acting on
| their own account, no admin permission required, just a valid token.
| "auth:api,api-parents": the same reasoning as Auth's logout routes — a
| Bearer token here might belong to either audience, and Laravel tries
| each guard in the list until one resolves it.
*/
Route::middleware('auth:api,api-parents')->prefix('users/me')->group(function () {
    Route::patch('password', [ProfileController::class, 'changePassword'])->name('users.me.password');
});
