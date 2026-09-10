<?php

declare(strict_types=1);

namespace App\Modules\Auth\Services;

use App\Core\Services\BaseService;
use App\Models\ParentAccount;
use App\Models\Staff;
use App\Modules\Auth\DTOs\AuthResultDTO;
use App\Modules\Auth\Exceptions\InvalidCredentialsException;
use App\Modules\Auth\Exceptions\InvalidRefreshTokenException;
use App\Modules\Auth\Exceptions\RefreshTokenReuseException;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\Hash;

/**
 * Orchestrates login, registration, refresh, and logout end to end — for
 * BOTH audiences the platform serves: `Staff` (admin/teacher/editor/viewer,
 * the dashboard) and `ParentAccount` (the public site). The two are
 * entirely separate tables/models (see the `staff` and `parents` table
 * migrations for why), so every method here is parameterized by "portal"
 * ('admin' or 'public') and resolves the matching model class internally —
 * there is no shared "User" type to fall back on.
 *
 * Issuing the access token is delegated to Sanctum directly
 * ($account->createToken() — the framework's own mechanism, and it works
 * identically for either model since both use HasApiTokens); issuing the
 * refresh token is delegated to RefreshTokenService, this project's own
 * addition on top of it. This class's job is only to coordinate the two
 * and enforce the business rules around them (credential checks, account
 * status, portal matching), not to reimplement either.
 */
class AuthService extends BaseService
{
    public function __construct(
        protected RefreshTokenService $refreshTokens,
    ) {}

    /**
     * Create a parent account and immediately sign it in — no separate
     * "verify then log in" step; the client goes straight from
     * registration to an authenticated session with its own token pair,
     * matching the auto-login behavior already in
     * ui/shared/js/auth.js::registerParent().
     */
    public function register(
        string $name,
        string $phone,
        string $email,
        string $password,
        ?string $deviceName = null,
    ): AuthResultDTO {
        return $this->transaction(function () use ($name, $phone, $email, $password, $deviceName) {
            $parent = ParentAccount::create([
                'name' => $name,
                'phone' => $phone,
                'email' => $email,
                'password' => Hash::make($password),
                'is_active' => true,
            ]);

            return $this->issueTokenPair($parent, $deviceName);
        });
    }

    /**
     * Authenticate an account by email/password and issue a fresh token
     * pair, resolved against the model matching `$portal`.
     *
     * @param string $portal Which sign-in surface this login came through —
     *   `'public'` looks the email up in `parents`, `'admin'` looks it up
     *   in `staff`. The two tables are entirely separate, so this alone
     *   (not a role check on a shared table) is what makes a parent's
     *   credentials meaningless on the admin login form and vice versa: a
     *   parent's email simply doesn't exist in the `staff` table to match
     *   against, and an admin's doesn't exist in `parents`.
     *
     * @throws InvalidCredentialsException wrong email, wrong password, or
     *   a deactivated account — one exception, one message, for all three
     *   (see InvalidCredentialsException's own docblock for why).
     */
    public function login(string $email, string $password, ?string $deviceName = null, string $portal = 'public'): AuthResultDTO
    {
        $account = $this->findAccountByEmail($email, $portal);

        if (! $account || ! Hash::check($password, $account->password)) {
            throw new InvalidCredentialsException();
        }

        if (! $account->is_active) {
            throw new InvalidCredentialsException();
        }

        return $this->transaction(function () use ($account, $deviceName) {
            $account->forceFill(['last_login_at' => Carbon::now()])->save();

            return $this->issueTokenPair($account, $deviceName);
        });
    }

    /**
     * Exchange a still-valid refresh token for a brand new token pair,
     * rotating (revoking) the old refresh token in the same step. Works
     * for either audience — the refresh token row itself already knows
     * which account (staff or parent) it belongs to via its polymorphic
     * `authenticatable` relation, so the caller never needs to say which.
     *
     * @throws InvalidRefreshTokenException the token doesn't exist, or has
     *   expired naturally — an ordinary outcome, the client just needs a
     *   fresh login.
     * @throws RefreshTokenReuseException the token exists but was already
     *   revoked (used once already) — a theft signal; every refresh token
     *   the account holds is revoked in response, forcing re-login everywhere.
     */
    public function refresh(string $plainRefreshToken, ?string $deviceName = null): AuthResultDTO
    {
        $refreshToken = $this->refreshTokens->findByPlainToken($plainRefreshToken);

        if (! $refreshToken) {
            throw new InvalidRefreshTokenException();
        }

        if ($refreshToken->isRevoked()) {
            $this->refreshTokens->revokeAllFor($refreshToken->authenticatable);
            $refreshToken->authenticatable->tokens()->delete();

            throw new RefreshTokenReuseException();
        }

        if ($refreshToken->isExpired()) {
            throw new InvalidRefreshTokenException();
        }

        return $this->transaction(function () use ($refreshToken, $deviceName) {
            $this->refreshTokens->revoke($refreshToken);

            return $this->issueTokenPair($refreshToken->authenticatable, $deviceName);
        });
    }

    /**
     * End the current session only: delete the access token the request
     * authenticated with, and revoke the one refresh token the client
     * hands back alongside it.
     *
     * The refresh token is a client-supplied argument, not looked up from
     * the authenticated account's "current" one — an account can hold
     * several valid refresh tokens at once (one per device/login), and
     * Sanctum's access token carries no link back to which refresh token
     * it was issued with. The client is the only party that knows which
     * pair it is holding, so it has to say which refresh token to retire.
     *
     * A refresh token that doesn't match this account, or doesn't exist at
     * all, is silently ignored rather than raising an error: the access
     * token has already been deleted by this point, so the session is
     * ending either way, and a client whose refresh token is stale or
     * already gone has nothing more to gain from an error message here.
     */
    public function logout(Staff|ParentAccount $account, ?string $plainRefreshToken): void
    {
        $account->currentAccessToken()?->delete();

        if (! $plainRefreshToken) {
            return;
        }

        $refreshToken = $this->refreshTokens->findByPlainToken($plainRefreshToken);

        if ($refreshToken
            && $refreshToken->authenticatable_type === $account::class
            && $refreshToken->authenticatable_id === $account->getKey()
        ) {
            $this->refreshTokens->revoke($refreshToken);
        }
    }

    /**
     * End every session the account has, on every device: every access
     * token and every refresh token.
     */
    public function logoutAll(Staff|ParentAccount $account): void
    {
        $this->refreshTokens->revokeAllFor($account);
        $account->tokens()->delete();
    }

    /**
     * Issue a fresh access + refresh token pair for an account, without
     * touching credentials — shared by login() and refresh(). Works for
     * either `Staff` or `ParentAccount` since both use HasApiTokens.
     */
    public function issueTokenPair(Staff|ParentAccount $account, ?string $deviceName = null): AuthResultDTO
    {
        $accessTtlMinutes = (int) config('auth-tokens.access_ttl_minutes');
        $expiresAt = Carbon::now()->addMinutes($accessTtlMinutes);

        $accessToken = $account->createToken(
            name: $deviceName ?? 'api',
            expiresAt: $expiresAt,
        )->plainTextToken;

        $refreshToken = $this->refreshTokens->issue($account, $deviceName);

        // UserResource (via AuthResultDTO::toResponseArray()) reads
        // ->roles directly for a Staff account (ParentAccount has no
        // roles at all — see its own docblock) — eager-load it here, the
        // one place every auth flow funnels through, instead of each
        // caller (login/register/refresh) remembering to.
        if ($account instanceof Staff) {
            $account->loadMissing('roles');
        }

        return new AuthResultDTO(
            user: $account,
            accessToken: $accessToken,
            refreshToken: $refreshToken,
            expiresInSeconds: $accessTtlMinutes * 60,
            expiresAt: $expiresAt,
        );
    }

    /**
     * Resolves which table an email is looked up in, based on the portal
     * the login attempt came through. Deliberately NOT a single query
     * across both tables — 'admin' never even looks in `parents` and vice
     * versa, so there's no possibility of a query bug leaking one
     * audience's account into the other's login path.
     */
    protected function findAccountByEmail(string $email, string $portal): Staff|ParentAccount|null
    {
        return match ($portal) {
            'admin' => Staff::where('email', $email)->first(),
            default => ParentAccount::where('email', $email)->first(),
        };
    }
}
