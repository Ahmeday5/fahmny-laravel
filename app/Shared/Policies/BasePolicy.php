<?php

namespace App\Shared\Policies;

use Illuminate\Auth\Access\HandlesAuthorization;

/**
 * Base class for every Policy in every module.
 *
 * Laravel's `HandlesAuthorization` trait already provides the `allow()`/
 * `deny()` helpers policies use to return rich authorization responses
 * (with a message) instead of a bare boolean. Wiring it in here means
 * every module's policy gets it automatically instead of each policy
 * remembering to `use` it individually.
 *
 * This class defines no `before()`/ability methods of its own — those are
 * inherently model/module-specific and belong entirely to the concrete
 * policy.
 */
abstract class BasePolicy
{
    use HandlesAuthorization;
}
