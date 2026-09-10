<?php

declare(strict_types=1);

namespace App\Modules\Users\Services;

use App\Core\Services\BaseService;
use App\Models\ParentAccount;
use App\Models\Staff;
use App\Modules\Auth\Services\RefreshTokenService;
use App\Modules\Users\Exceptions\CannotDeleteProtectedAdminException;
use App\Modules\Users\Exceptions\CurrentPasswordIncorrectException;
use App\Modules\Users\Exceptions\UserInUseException;
use App\Modules\Users\Mail\StaffCredentialsMail;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\QueryException;
use Illuminate\Pagination\LengthAwarePaginator;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Str;

/**
 * Admin-facing CRUD over staff accounts — admin/teacher/editor/viewer, the
 * `staff` table. Parents are an entirely separate table/model
 * (`App\Models\ParentAccount`) with their own self-service registration
 * (`App\Modules\Auth\Services\AuthService::register()`) and are not
 * reachable through this service at all anymore — see the `staff`/
 * `parents` table migrations for why the platform's old single `users`
 * table was split in two, and CannotDeleteParentException's removal
 * (a parent can no longer even be looked up here, so there's nothing left
 * to guard against deleting).
 */
class UserService extends BaseService
{
    public function __construct(
        protected RefreshTokenService $refreshTokens,
    ) {}

    /**
     * Maximum rows a caller can request per page — a client-supplied
     * per_page is honored up to this, not passed straight through,
     * so nobody can force an unbounded query (e.g. per_page=999999).
     */
    protected const MAX_PER_PAGE = 100;

    protected const DEFAULT_PER_PAGE = 15;

    /**
     * @return LengthAwarePaginator<int, Staff>
     */
    public function list(
        ?int $roleId = null,
        ?string $search = null,
        ?bool $isActive = null,
        ?int $perPage = null,
    ): LengthAwarePaginator {
        return Staff::query()
            // whereHas, not the role() scope: role() resolves $roleId via
            // Role::findById() and throws RoleDoesNotExist for an id that
            // matches no row — a plain "no results" is what a filter
            // should do instead. ListUsersRequest already validates
            // role_id against exists:roles,id, so this is a second,
            // cheap layer of the same guarantee.
            ->when($roleId, fn (Builder $query) => $query->whereHas(
                'roles',
                fn (Builder $query) => $query->where('id', $roleId),
            ))
            ->when($search, fn (Builder $query) => $this->applySearch($query, $search))
            ->when($isActive !== null, fn (Builder $query) => $query->where('is_active', $isActive))
            ->with('roles')
            ->latest()
            ->paginate($this->resolvePerPage($perPage));
    }

    /**
     * One free-text field searching name, email, and phone together —
     * the admin UI offers a single search box, not one input per column
     * (see UserController's docblock for why).
     */
    protected function applySearch(Builder $query, string $search): Builder
    {
        return $query->where(function (Builder $query) use ($search) {
            $query->where('name', 'like', "%{$search}%")
                ->orWhere('email', 'like', "%{$search}%")
                ->orWhere('phone', 'like', "%{$search}%");
        });
    }

    protected function resolvePerPage(?int $perPage): int
    {
        if ($perPage === null || $perPage < 1) {
            return self::DEFAULT_PER_PAGE;
        }

        return min($perPage, self::MAX_PER_PAGE);
    }

    public function find(string $id): Staff
    {
        return Staff::with('roles')->findOrFail($id);
    }

    /**
     * Create a staff (teacher/admin/custom-role) account with a generated
     * password, and assign the given role (by id — see StoreUserRequest's
     * docblock for why).
     */
    public function create(string $name, string $email, ?string $phone, int $roleId): Staff
    {
        $plainPassword = $this->generatePassword();

        $staff = $this->transaction(function () use ($name, $email, $phone, $roleId, $plainPassword) {
            $staff = Staff::create([
                'name' => $name,
                'email' => $email,
                'phone' => $phone,
                'password' => Hash::make($plainPassword),
                'is_active' => true,
                'email_verified_at' => now(),
            ]);

            $staff->assignRole($roleId);

            return $staff;
        });

        $this->sendCredentials($staff, $plainPassword, isNewAccount: true);

        return $staff->load('roles');
    }

    /**
     * @param array<string, mixed> $attributes name/email/phone — only
     *   the keys present are changed.
     */
    public function update(Staff $staff, array $attributes, ?int $roleId): Staff
    {
        return $this->transaction(function () use ($staff, $attributes, $roleId) {
            if ($attributes !== []) {
                $staff->update($attributes);
            }

            if ($roleId !== null) {
                $staff->syncRoles([$roleId]);
            }

            return $staff->load('roles');
        });
    }

    /**
     * Toggle whether a staff account can log in, without touching their
     * data. Deactivating also ends every session they currently hold — an
     * access/refresh token issued before the toggle would otherwise keep
     * working until it naturally expired.
     */
    public function setActive(Staff $staff, bool $isActive): Staff
    {
        return $this->transaction(function () use ($staff, $isActive) {
            $staff->update(['is_active' => $isActive]);

            if (! $isActive) {
                $this->refreshTokens->revokeAllFor($staff);
                $staff->tokens()->delete();
            }

            return $staff->load('roles');
        });
    }

    /**
     * Admin-triggered password reset for a staff account who can't log in
     * to change it themselves (see ChangeOwnPasswordRequest's docblock
     * for the self-service counterpart). The admin never sees the new
     * password — the system generates it and emails it directly to the
     * account owner, the same way account creation does.
     *
     * Ending every existing session is deliberate, not incidental: if
     * this reset was requested because the account is suspected
     * compromised, the old password (and anything logged in with it)
     * must stop working the instant a new one is issued.
     */
    public function resetPassword(Staff $staff): Staff
    {
        $plainPassword = $this->generatePassword();

        $this->transaction(function () use ($staff, $plainPassword) {
            $staff->update(['password' => Hash::make($plainPassword)]);
            $this->refreshTokens->revokeAllFor($staff);
            $staff->tokens()->delete();
        });

        $this->sendCredentials($staff, $plainPassword, isNewAccount: false);

        return $staff->load('roles');
    }

    /**
     * Self-service password change for ANY logged-in account — staff or
     * parent — who remembers their current password; nobody else is
     * involved. Ends every OTHER session (not this one — the request that
     * just proved the account's identity keeps working) so a password
     * change actually locks out anyone who had the old one.
     *
     * Takes `Authenticatable`, not `Staff`, deliberately: unlike every
     * other method in this class (which only ever operate on staff, see
     * the class docblock), this one path is shared by both audiences —
     * see ProfileController's route (`auth:api,api-parents`).
     *
     * @throws CurrentPasswordIncorrectException
     */
    public function changeOwnPassword(Staff|ParentAccount $account, string $currentPassword, string $newPassword): void
    {
        if (! Hash::check($currentPassword, $account->password)) {
            throw new CurrentPasswordIncorrectException();
        }

        $this->transaction(function () use ($account, $newPassword) {
            $account->update(['password' => Hash::make($newPassword)]);

            $currentTokenId = $account->currentAccessToken()?->getKey();

            $this->refreshTokens->revokeAllFor($account);
            $account->tokens()->where('id', '!=', $currentTokenId)->delete();
        });
    }

    /**
     * Emails a freshly (re)generated password to its owner. Falls back
     * to a dev-only log line when no real mail driver is configured
     * (MAIL_MAILER=log) — mirrors AdminUserSeeder's own env-gated
     * behavior, so local development never requires real SMTP.
     */
    protected function sendCredentials(Staff $staff, string $plainPassword, bool $isNewAccount): void
    {
        if (config('mail.default') === 'log') {
            logger()->info('Generated password for staff account (dev-only log; configure a real MAIL_MAILER to send it for real)', [
                'staff_id' => $staff->id,
                'email' => $staff->email,
                'password' => $plainPassword,
                'is_new_account' => $isNewAccount,
            ]);

            return;
        }

        Mail::to($staff->email)->send(new StaffCredentialsMail($staff, $plainPassword, $isNewAccount));
    }

    /**
     * @throws CannotDeleteProtectedAdminException the one admin account
     *   AdminUserSeeder created — never deletable, by anyone.
     * @throws UserInUseException the account is still referenced by other
     *   records (e.g. courses/bookings, once those modules exist) via a
     *   non-cascading foreign key.
     */
    public function delete(Staff $staff): void
    {
        if ($this->isProtectedAdmin($staff)) {
            throw new CannotDeleteProtectedAdminException();
        }

        try {
            $staff->delete();
        } catch (QueryException $e) {
            if ($this->isForeignKeyViolation($e)) {
                throw new UserInUseException(previous: $e);
            }

            throw $e;
        }
    }

    /**
     * Whether $staff is the one account AdminUserSeeder created —
     * identified by email against config('admin.seed_email'), not by a
     * database flag, so the seeder itself needs no schema change (see
     * CannotDeleteProtectedAdminException's docblock).
     */
    protected function isProtectedAdmin(Staff $staff): bool
    {
        $protectedEmail = config('admin.seed_email');

        return $protectedEmail && $staff->email === $protectedEmail;
    }

    protected function isForeignKeyViolation(QueryException $e): bool
    {
        // MySQL raises SQLSTATE 23000 for several distinct constraint
        // violations (not just foreign keys), so the driver error code
        // (1451, "cannot delete or update a parent row") is what
        // actually narrows this down; SQLite instead raises its own
        // "FOREIGN KEY constraint failed" text under SQLSTATE 23000.
        return str_contains($e->getMessage(), '1451')
            || str_contains($e->getMessage(), 'FOREIGN KEY constraint failed');
    }

    protected function generatePassword(): string
    {
        // Not user-memorable by design — this password only ever exists
        // to be emailed once and immediately changed; a teacher/admin
        // resets it via the admin-triggered reset-password flow, not by
        // recalling this value later.
        return 'Edu#'.Str::random(10).'!';
    }
}
