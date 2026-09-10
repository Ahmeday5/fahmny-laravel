<?php

declare(strict_types=1);

namespace App\Core\Traits;

use Illuminate\Database\Eloquent\Concerns\HasUuids;

/**
 * Opt-in UUID primary key for any Eloquent model.
 *
 * This is a thin, intention-revealing wrapper around Laravel's own
 * `HasUuids` concern — it exists so a model reads `use HasUuid;` instead
 * of reaching into `Illuminate\Database\Eloquent\Concerns\HasUuids`
 * directly, matching the naming style of every other trait in the
 * project. It adds no behavior beyond what Laravel's trait already does.
 */
trait HasUuid
{
    use HasUuids;
}
