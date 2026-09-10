<?php

declare(strict_types=1);

namespace App\Shared\Traits;

use App\Shared\Enums\ApiMessage;
use App\Shared\Enums\ApiStatusCode;
use App\Shared\Services\ApiResponseService;
use Illuminate\Contracts\Pagination\LengthAwarePaginator as LengthAwarePaginatorContract;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Resources\Json\ResourceCollection;

/**
 * Gives controllers `$this->success()` / `$this->error()` / etc. instead of
 * calling `ApiResponseService::success()` by name every time.
 *
 * All of the actual envelope logic lives in `ApiResponseService` — this
 * trait is a thin, controller-friendly forward to it, so both a controller
 * method and a non-controller caller (an exception, the exception handler)
 * end up building the exact same JSON shape.
 */
trait ApiResponse
{
    protected function success(
        mixed $data = null,
        ApiMessage|string $message = ApiMessage::Success,
        ApiStatusCode|int $status = ApiStatusCode::Ok,
    ): JsonResponse {
        return ApiResponseService::success($data, $message, $status);
    }

    protected function created(mixed $data = null, ApiMessage|string $message = ApiMessage::Created): JsonResponse
    {
        return ApiResponseService::created($data, $message);
    }

    protected function noContent(): JsonResponse
    {
        return ApiResponseService::noContent();
    }

    protected function error(
        ApiMessage|string $message = ApiMessage::ServerError,
        ApiStatusCode|int $status = ApiStatusCode::BadRequest,
        mixed $errors = null,
        ?string $errorCode = null,
    ): JsonResponse {
        return ApiResponseService::error($message, $status, $errors, $errorCode);
    }

    /**
     * @param array<string, array<int, string>> $errors
     */
    protected function validationError(
        array $errors,
        ApiMessage|string $message = ApiMessage::ValidationFailed,
    ): JsonResponse {
        return ApiResponseService::validationError($errors, $message);
    }

    protected function paginated(
        LengthAwarePaginatorContract|ResourceCollection $data,
        ApiMessage|string $message = ApiMessage::Success,
        ApiStatusCode|int $status = ApiStatusCode::Ok,
    ): JsonResponse {
        return ApiResponseService::paginated($data, $message, $status);
    }
}
