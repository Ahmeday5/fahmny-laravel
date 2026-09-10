<?php

declare(strict_types=1);

namespace App\Shared\Services;

use App\Shared\Enums\ApiMessage;
use App\Shared\Enums\ApiStatusCode;
use Illuminate\Contracts\Pagination\LengthAwarePaginator as LengthAwarePaginatorContract;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Resources\Json\ResourceCollection;

/**
 * The single source of truth for the API's JSON response envelope.
 *
 * Every response the API sends — success, error, validation failure, or
 * paginated list — is built here, once. Controllers use it via the
 * `ApiResponse` trait; anywhere that isn't a controller (exceptions, the
 * exception handler in `bootstrap/app.php`) calls it statically. Either
 * way the shape can never drift, because there is only one implementation.
 *
 * Envelope shape:
 *   { "success": bool, "message": string, "data": mixed, "errors": mixed, "error_code": string, "meta": mixed }
 *
 * `data`, `errors`, `error_code`, and `meta` are omitted from the payload
 * entirely when not applicable, rather than being sent as null noise.
 */
final class ApiResponseService
{
    /**
     * A successful response with an optional payload.
     */
    public static function success(
        mixed $data = null,
        ApiMessage|string $message = ApiMessage::Success,
        ApiStatusCode|int $status = ApiStatusCode::Ok,
    ): JsonResponse {
        $isPaginated = $data instanceof LengthAwarePaginatorContract
            || ($data instanceof ResourceCollection && $data->resource instanceof LengthAwarePaginatorContract);

        if ($isPaginated) {
            return self::paginated($data, $message, $status);
        }

        return self::respond(
            success: true,
            message: self::resolveMessage($message),
            status: self::resolveStatus($status),
            data: $data,
        );
    }

    /**
     * A created-resource response (HTTP 201).
     */
    public static function created(mixed $data = null, ApiMessage|string $message = ApiMessage::Created): JsonResponse
    {
        return self::success($data, $message, ApiStatusCode::Created);
    }

    /**
     * A no-content response (HTTP 204), e.g. after a delete.
     */
    public static function noContent(): JsonResponse
    {
        return response()->json(null, ApiStatusCode::NoContent->value);
    }

    /**
     * An error response with a consistent shape.
     */
    public static function error(
        ApiMessage|string $message = ApiMessage::ServerError,
        ApiStatusCode|int $status = ApiStatusCode::BadRequest,
        mixed $errors = null,
        ?string $errorCode = null,
    ): JsonResponse {
        return self::respond(
            success: false,
            message: self::resolveMessage($message),
            status: self::resolveStatus($status),
            errors: $errors,
            errorCode: $errorCode,
        );
    }

    /**
     * A validation-failure response (HTTP 422) with a field => messages map.
     *
     * @param array<string, array<int, string>> $errors
     */
    public static function validationError(
        array $errors,
        ApiMessage|string $message = ApiMessage::ValidationFailed,
    ): JsonResponse {
        return self::error($message, ApiStatusCode::UnprocessableEntity, $errors);
    }

    /**
     * A paginated success response, with page metadata under `meta`.
     */
    public static function paginated(
        LengthAwarePaginatorContract|ResourceCollection $data,
        ApiMessage|string $message = ApiMessage::Success,
        ApiStatusCode|int $status = ApiStatusCode::Ok,
    ): JsonResponse {
        $paginator = $data instanceof ResourceCollection ? $data->resource : $data;

        return self::respond(
            success: true,
            message: self::resolveMessage($message),
            status: self::resolveStatus($status),
            data: $data instanceof ResourceCollection ? $data : $paginator->items(),
            meta: [
                'current_page' => $paginator->currentPage(),
                'per_page' => $paginator->perPage(),
                'total' => $paginator->total(),
                'last_page' => $paginator->lastPage(),
            ],
        );
    }

    /**
     * Build the final JSON envelope. Every public method above funnels
     * through here so the shape is defined in exactly one place.
     */
    private static function respond(
        bool $success,
        string $message,
        int $status,
        mixed $data = null,
        mixed $errors = null,
        ?string $errorCode = null,
        mixed $meta = null,
    ): JsonResponse {
        $payload = [
            'success' => $success,
            'message' => $message,
        ];

        if ($data !== null) {
            $payload['data'] = $data;
        }

        if ($errors !== null) {
            $payload['errors'] = $errors;
        }

        if ($errorCode !== null) {
            $payload['error_code'] = $errorCode;
        }

        if ($meta !== null) {
            $payload['meta'] = $meta;
        }

        return response()->json($payload, $status);
    }

    private static function resolveMessage(ApiMessage|string $message): string
    {
        return $message instanceof ApiMessage ? $message->value : $message;
    }

    private static function resolveStatus(ApiStatusCode|int $status): int
    {
        return $status instanceof ApiStatusCode ? $status->value : $status;
    }
}
