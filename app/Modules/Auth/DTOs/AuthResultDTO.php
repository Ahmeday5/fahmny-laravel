<?php

declare(strict_types=1);

namespace App\Modules\Auth\DTOs;

use App\Core\DTOs\BaseDTO;
use App\Models\ParentAccount;
use App\Models\Staff;
use App\Modules\Auth\Resources\UserResource;
use Illuminate\Support\Carbon;

/**
 * Carries the outcome of a successful login/register/refresh from
 * AuthService out to the controller — a typed value instead of a loosely-
 * shaped array, so the controller can't misspell a key that only fails at
 * runtime.
 *
 * `$user` holds either a `Staff` or a `ParentAccount` — see AuthService's
 * own docblock for why the two are separate models rather than one shared
 * `User` type.
 */
final class AuthResultDTO extends BaseDTO
{
    public function __construct(
        public readonly Staff|ParentAccount $user,
        public readonly string $accessToken,
        public readonly string $refreshToken,
        public readonly int $expiresInSeconds,
        public readonly Carbon $expiresAt,
    ) {}

    /**
     * The wire shape every auth endpoint that issues a token pair
     * (login, register, and refresh) responds with — defined once here
     * so a controller never rebuilds this array by hand.
     *
     * Both expires_in (a duration in seconds, relative to "now") and
     * expires_at (an absolute timestamp) are included — expires_in is
     * what a client should actually schedule its refresh against (it
     * doesn't depend on the client's clock being correct), expires_at is
     * there for humans reading the response (Swagger, logs, debugging).
     *
     * @return array<string, mixed>
     */
    public function toResponseArray(): array
    {
        return [
            'user' => new UserResource($this->user),
            'access_token' => $this->accessToken,
            'refresh_token' => $this->refreshToken,
            'token_type' => 'Bearer',
            'expires_in' => $this->expiresInSeconds,
            'expires_at' => $this->expiresAt->toIso8601String(),
        ];
    }
}
