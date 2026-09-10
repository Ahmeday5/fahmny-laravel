<?php

declare(strict_types=1);

namespace App\Core\Traits;

use Illuminate\Database\Eloquent\Concerns\HasUlids;

/**
 * Opt-in ULID primary key for any Eloquent model.
 *
 * A thin, intention-revealing wrapper around Laravel's own `HasUlids`
 * concern, matching `HasUuid`'s naming style. Prefer this over `HasUuid`
 * when a module wants IDs that sort chronologically (ULIDs are
 * lexicographically sortable by creation time; UUIDv4s are not).
 */
trait HasUlid
{
    use HasUlids;
}
