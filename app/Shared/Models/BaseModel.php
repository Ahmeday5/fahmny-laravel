<?php

namespace App\Shared\Models;

use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Model;

/**
 * Every Eloquent model in every module extends this instead of Model
 * directly.
 *
 * It exists so that project-wide model behavior (casts every model should
 * have, a UUID opt-in hook, consistent date formatting) is defined once
 * here. A future project-wide change to how models behave is then a single
 * edit instead of a find-and-replace across every module.
 *
 * This class intentionally has no business logic and no table/fillable
 * definitions — those belong entirely to the concrete model.
 */
abstract class BaseModel extends Model
{
    /**
     * Casts common to every model in the project.
     *
     * Concrete models merge their own casts on top via the `casts()`
     * method; returning an array here (rather than the static $casts
     * property) keeps this compatible with models that also define
     * their own `casts()` override, since PHP allows overriding a
     * parent method and calling `parent::casts()` to merge in these.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'created_at' => 'datetime',
            'updated_at' => 'datetime',
        ];
    }

    /**
     * Opt-in hook for UUID primary keys.
     *
     * A model that wants a UUID primary key uses Laravel's native
     * `Illuminate\Database\Eloquent\Concerns\HasUuids` trait directly
     * (it already provides `newUniqueId()`, `uniqueIds()`, and disables
     * `incrementing`/`keyType`). This method exists only as a documented
     * extension point — it is not itself a UUID implementation, to avoid
     * forcing UUIDs on every model in the project.
     */
    public function usesUuids(): bool
    {
        return in_array(
            HasUuids::class,
            class_uses_recursive($this),
            true,
        );
    }
}
