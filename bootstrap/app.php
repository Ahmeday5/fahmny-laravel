<?php

use App\Core\Exceptions\BaseException;
use App\Http\Middleware\ForceJsonResponse;
use App\Shared\Enums\ApiMessage;
use App\Shared\Enums\ApiStatusCode;
use App\Shared\Services\ApiResponseService;
use Illuminate\Auth\Access\AuthorizationException;
use Illuminate\Auth\AuthenticationException;
use Illuminate\Database\Eloquent\ModelNotFoundException;
use Illuminate\Foundation\Application;
use Illuminate\Foundation\Configuration\Exceptions;
use Illuminate\Foundation\Configuration\Middleware;
use Illuminate\Http\Middleware\HandleCors;
use Illuminate\Http\Request;
use Illuminate\Http\Exceptions\ThrottleRequestsException;
use Illuminate\Validation\ValidationException;
use Spatie\Permission\Exceptions\PermissionDoesNotExist;
use Spatie\Permission\Exceptions\RoleDoesNotExist;
use Spatie\Permission\Exceptions\UnauthorizedException as PermissionUnauthorizedException;
use Spatie\Permission\Middleware\PermissionMiddleware;
use Spatie\Permission\Middleware\RoleMiddleware;
use Spatie\Permission\Middleware\RoleOrPermissionMiddleware;
use Symfony\Component\HttpKernel\Exception\NotFoundHttpException;

return Application::configure(basePath: dirname(__DIR__))
    ->withRouting(
        web: __DIR__.'/../routes/web.php',
        api: __DIR__.'/../routes/api.php',
        commands: __DIR__.'/../routes/console.php',
        health: '/up',
    )
    ->withMiddleware(function (Middleware $middleware): void {
        $middleware->api(prepend: [
            HandleCors::class,
            ForceJsonResponse::class,
        ]);

        // Named limiter defined in AppServiceProvider::configureRateLimiting().
        $middleware->throttleApi('api');

        $middleware->trustProxies(at: '*');

        // Spatie Permission ships these middleware classes but does not
        // register aliases for Laravel 11+/12's middleware system — the
        // application must do it. This makes `->middleware('role:admin')`,
        // `->middleware('permission:orders.view')`, and
        // `->middleware('role_or_permission:admin|orders.view')` available
        // to every module's routes.
        $middleware->alias([
            'role' => RoleMiddleware::class,
            'permission' => PermissionMiddleware::class,
            'role_or_permission' => RoleOrPermissionMiddleware::class,
        ]);
    })
    ->withExceptions(function (Exceptions $exceptions): void {
        $exceptions->shouldRenderJsonWhen(function (Request $request, Throwable $e) {
            return $request->is('api/*') || $request->expectsJson();
        });

        // Expected, "the client did something wrong" exceptions are not
        // logged as errors — only genuinely unexpected failures are.
        $exceptions->dontReport([
            ValidationException::class,
            AuthenticationException::class,
            AuthorizationException::class,
            ModelNotFoundException::class,
            NotFoundHttpException::class,
            PermissionUnauthorizedException::class,
            ThrottleRequestsException::class,
            RoleDoesNotExist::class,
            PermissionDoesNotExist::class,
        ]);

        // Domain/business exceptions already know their own status code,
        // error code, and message — BaseException::render() builds the
        // envelope itself, so this just has to defer to it.
        $exceptions->render(function (BaseException $e, Request $request) {
            return $e->render($request);
        });

        // Failed validation (e.g. from $request->validate() outside of a
        // BaseRequest) gets the same 422 shape BaseRequest already uses.
        $exceptions->render(function (ValidationException $e, Request $request) {
            if ($request->is('api/*') || $request->expectsJson()) {
                return ApiResponseService::validationError($e->errors());
            }
        });

        $exceptions->render(function (AuthenticationException $e, Request $request) {
            if ($request->is('api/*') || $request->expectsJson()) {
                return ApiResponseService::error(ApiMessage::Unauthorized, ApiStatusCode::Unauthorized);
            }
        });

        $exceptions->render(function (AuthorizationException $e, Request $request) {
            if ($request->is('api/*') || $request->expectsJson()) {
                return ApiResponseService::error(ApiMessage::Forbidden, ApiStatusCode::Forbidden);
            }
        });

        // Thrown by Spatie's `role`/`permission`/`role_or_permission`
        // middleware when the authenticated user lacks the required
        // role/permission (or isn't authenticated at all).
        $exceptions->render(function (PermissionUnauthorizedException $e, Request $request) {
            if ($request->is('api/*') || $request->expectsJson()) {
                return ApiResponseService::error(ApiMessage::Forbidden, ApiStatusCode::Forbidden);
            }
        });

        $exceptions->render(function (ModelNotFoundException $e, Request $request) {
            if ($request->is('api/*') || $request->expectsJson()) {
                return ApiResponseService::error(ApiMessage::NotFound, ApiStatusCode::NotFound);
            }
        });

        // Thrown by Spatie's Role::findByName()/findById() (and the
        // equivalent for permissions) when nothing matches — a defensive
        // net for any future code path that passes a role/permission
        // straight to Spatie without validating it first (every current
        // one does validate — e.g. StoreUserRequest's exists:roles,id —
        // so this should never actually fire in practice).
        $exceptions->render(function (RoleDoesNotExist $e, Request $request) {
            if ($request->is('api/*') || $request->expectsJson()) {
                return ApiResponseService::error(ApiMessage::NotFound, ApiStatusCode::NotFound);
            }
        });

        $exceptions->render(function (PermissionDoesNotExist $e, Request $request) {
            if ($request->is('api/*') || $request->expectsJson()) {
                return ApiResponseService::error(ApiMessage::NotFound, ApiStatusCode::NotFound);
            }
        });

        $exceptions->render(function (NotFoundHttpException $e, Request $request) {
            if ($request->is('api/*') || $request->expectsJson()) {
                return ApiResponseService::error(ApiMessage::NotFound, ApiStatusCode::NotFound);
            }
        });

        // Thrown by the rate limiter (throttle:api, throttle:auth, ...)
        // once a client exceeds its allotted requests per minute. Kept as
        // its own 429 with the standard Retry-After header, rather than
        // falling through to the generic Throwable handler below (which
        // would otherwise report it as a 500 and hide the real reason).
        $exceptions->render(function (ThrottleRequestsException $e, Request $request) {
            if ($request->is('api/*') || $request->expectsJson()) {
                return ApiResponseService::error(
                    ApiMessage::TooManyRequests,
                    ApiStatusCode::TooManyRequests,
                    errorCode: 'too_many_requests',
                )->withHeaders($e->getHeaders());
            }
        });

        // Anything else (a genuinely unexpected error) still gets the
        // unified shape, but the real message is hidden outside debug
        // mode so internals are never leaked to API clients.
        $exceptions->render(function (Throwable $e, Request $request) {
            if (! $request->is('api/*') && ! $request->expectsJson()) {
                return null;
            }

            $message = config('app.debug')
                ? $e->getMessage()
                : ApiMessage::ServerError->value;

            return ApiResponseService::error($message, ApiStatusCode::InternalServerError);
        });
    })->create();
