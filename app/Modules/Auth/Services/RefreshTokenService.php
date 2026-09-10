<?php

declare(strict_types=1);

namespace App\Modules\Auth\Services;

use App\Core\Services\BaseService;
use App\Models\ParentAccount;
use App\Models\Staff;
use App\Modules\Auth\Models\RefreshToken;
use Illuminate\Support\Carbon;
use Illuminate\Support\Str;

/**
 * Issues and rotates refresh tokens — for either `Staff` or `ParentAccount`
 * accounts (see RefreshToken's own docblock for why the relation is
 * polymorphic).
 *
 * Sanctum only knows how to create access tokens (`$account->createToken()`,
 * stored in `personal_access_tokens`) — it has no concept of a refresh
 * token. This service is the project's own layer on top of Sanctum that
 * adds one: a long-lived, single-use secret stored hashed in the
 * `refresh_tokens` table (never as plaintext — same reasoning as password
 * storage). The plaintext is generated here and returned to the caller
 * exactly once, at issue time; after that only its hash exists anywhere.
 */
class RefreshTokenService extends BaseService
{
    /**
     * Generate and store a new refresh token for the given account,
     * returning its plaintext value (the only time it is ever available
     * in the clear — the caller must hand it to the client immediately).
     */
    public function issue(Staff|ParentAccount $account, ?string $deviceName = null): string
    {
        $plainToken = Str::random(64);

        RefreshToken::create([
            'authenticatable_type' => $account::class,
            'authenticatable_id' => $account->getKey(),
            'token' => $this->hash($plainToken),
            'device_name' => $deviceName,
            'expires_at' => Carbon::now()->addDays((int) config('auth-tokens.refresh_ttl_days')),
        ]);

        return $plainToken;
    }

    /**
     * Look up the refresh token record matching a plaintext value, if any.
     */
    public function findByPlainToken(string $plainToken): ?RefreshToken
    {
        return RefreshToken::where('token', $this->hash($plainToken))->first();
    }

    /**
     * Revoke a single refresh token (marks it used, not deleted — see
     * RefreshToken::isRevoked()/isValid() for why revoked rows are kept
     * rather than removed: distinguishing "never existed" from "already
     * used" is what makes reuse detection possible).
     */
    public function revoke(RefreshToken $refreshToken): void
    {
        $refreshToken->update(['revoked_at' => Carbon::now()]);
    }

    /**
     * Revoke every refresh token an account holds, across every device.
     *
     * Called when reuse of an already-revoked token is detected (a strong
     * signal of theft — see the Refresh Token phase of the auth roadmap),
     * and after a password reset.
     */
    public function revokeAllFor(Staff|ParentAccount $account): void
    {
        RefreshToken::where('authenticatable_type', $account::class)
            ->where('authenticatable_id', $account->getKey())
            ->whereNull('revoked_at')
            ->update(['revoked_at' => Carbon::now()]);
    }

    /**
     * Hash a plaintext refresh token for storage/lookup.
     *
     * A refresh token is a high-entropy random string, not a
     * user-chosen password — a fast hash (SHA-256) is the correct tool
     * here, not bcrypt/Argon2 (those defend against low-entropy guessing,
     * which does not apply to a 64-char random value, and would make
     * every refresh request unnecessarily slow).
     */
    protected function hash(string $plainToken): string
    {
        return hash('sha256', $plainToken);
    }
}
