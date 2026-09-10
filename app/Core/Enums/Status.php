<?php

declare(strict_types=1);

namespace App\Core\Enums;

/**
 * A generic active/inactive toggle for any record that just needs an
 * on/off state (e.g. a setting, a feature flag row).
 *
 * A module whose "status" has more than two states or module-specific
 * meaning (e.g. `OrderStatus::Shipped`) defines its own enum in
 * `Modules/{Name}/Enums` instead of reusing or extending this one.
 */
enum Status: string
{
    case Active = 'active';
    case Inactive = 'inactive';

    public function isActive(): bool
    {
        return $this === self::Active;
    }
}
