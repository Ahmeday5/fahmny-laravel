<?php

declare(strict_types=1);

namespace App\Core\Exceptions;

use App\Shared\Enums\ApiMessage;
use App\Shared\Enums\ApiStatusCode;
use App\Shared\Traits\ApiResponse;
use Exception;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Throwable;

/**
 * Every custom business/domain exception extends this.
 *
 * It gives all exceptions in the project a consistent HTTP status code and
 * renders through the same `ApiResponse` envelope every controller uses,
 * so an exception's JSON shape never drifts from a normal error response.
 */
abstract class BaseException extends Exception
{
    use ApiResponse;

    /**
     * The HTTP status code this exception maps to.
     */
    protected ApiStatusCode $statusCode = ApiStatusCode::InternalServerError;

    /**
     * A stable, machine-readable error code for API consumers.
     */
    protected string $errorCode = 'internal_error';

    public function __construct(string $message = '', ?Throwable $previous = null)
    {
        parent::__construct($message ?: $this->defaultMessage(), 0, $previous);
    }

    /**
     * The message used when no explicit message is given.
     */
    protected function defaultMessage(): string
    {
        return ApiMessage::ServerError->value;
    }

    public function statusCode(): ApiStatusCode
    {
        return $this->statusCode;
    }

    public function errorCode(): string
    {
        return $this->errorCode;
    }

    /**
     * Whether this exception represents a genuine, unexpected failure
     * that should be logged. Business exceptions default to `false` (an
     * "order cannot be cancelled" is an expected outcome, not a bug worth
     * an error log). A concrete exception representing a real failure
     * (e.g. a payment gateway integration error) should override this to
     * return `true`.
     */
    protected bool $shouldReport = false;

    /**
     * Laravel calls an exception's own `report()` method, if present, to
     * decide whether to log it: returning `true` (or void) tells the
     * handler "this has been reported, skip the default logger"; only
     * returning exactly `false` lets the exception fall through to the
     * normal logger. `$shouldReport` is inverted into that return value
     * here so a subclass only ever has to set one intuitive boolean.
     */
    public function report(): bool
    {
        return ! $this->shouldReport;
    }

    /**
     * Render the exception as a JSON response for API/JSON requests.
     */
    public function render(Request $request): ?JsonResponse
    {
        if (! $request->is('api/*') && ! $request->expectsJson()) {
            return null;
        }

        return $this->error(
            message: $this->getMessage(),
            status: $this->statusCode(),
            errorCode: $this->errorCode(),
        );
    }
}
