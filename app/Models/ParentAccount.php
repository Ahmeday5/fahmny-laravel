<?php

namespace App\Models;

use App\Core\Traits\HasUuid;
use Database\Factories\ParentAccountFactory;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Laravel\Sanctum\HasApiTokens;

/**
 * The public site's own users — self-registered via POST /api/auth/register,
 * never created or provisioned by an admin. Entirely separate from `Staff`:
 * see the `parents` table migration's docblock for why the platform's one-
 * `users`-table design was split into `staff` + `parents`.
 *
 * No `HasRoles`: a parent's access to their own data is ownership-based
 * (their own child's grades, their own bookings), never a Spatie permission
 * — see RolesAndPermissionsSeeder's docblock on the old `users` table for
 * the same reasoning, which still applies unchanged here.
 */
class ParentAccount extends Authenticatable
{
    /** @use HasFactory<ParentAccountFactory> */
    use HasApiTokens, HasFactory, HasUuid, Notifiable;

    protected $table = 'parents';

    /**
     * The attributes that are mass assignable.
     *
     * @var list<string>
     */
    protected $fillable = [
        'name',
        'email',
        'phone',
        'password',
        'is_active',
        'email_verified_at',
    ];

    /**
     * The attributes that should be hidden for serialization.
     *
     * @var list<string>
     */
    protected $hidden = [
        'password',
        'remember_token',
    ];

    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password' => 'hashed',
            'is_active' => 'boolean',
            'last_login_at' => 'datetime',
        ];
    }
}
