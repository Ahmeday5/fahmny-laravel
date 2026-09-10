<?php

declare(strict_types=1);

namespace App\Modules\Auth\Models;

use App\Shared\Models\BaseModel;
use Illuminate\Database\Eloquent\Relations\MorphTo;

/**
 * A single long-lived refresh token issued to an account at login, stored
 * hashed. Rotated (revoked + replaced) on every use — see the Refresh
 * Token phase of the auth roadmap for why.
 *
 * Polymorphic (`authenticatable`), not a hard `belongsTo(Staff)` or
 * `belongsTo(ParentAccount)` — a single refresh token row can belong to
 * either kind of account (see the migration's docblock), so one relation
 * has to cover both rather than the model knowing in advance which table
 * owns any given row.
 */
class RefreshToken extends BaseModel
{
    protected $fillable = [
        'authenticatable_type',
        'authenticatable_id',
        'token',
        'device_name',
        'expires_at',
        'revoked_at',
    ];

    protected function casts(): array
    {
        return array_merge(parent::casts(), [
            'expires_at' => 'datetime',
            'revoked_at' => 'datetime',
        ]);
    }

    public function authenticatable(): MorphTo
    {
        return $this->morphTo();
    }

    public function isExpired(): bool
    {
        return $this->expires_at->isPast();
    }

    public function isRevoked(): bool
    {
        return $this->revoked_at !== null;
    }

    public function isValid(): bool
    {
        return ! $this->isExpired() && ! $this->isRevoked();
    }
}
