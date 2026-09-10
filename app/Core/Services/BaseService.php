<?php

namespace App\Core\Services;

use Illuminate\Support\Facades\DB;

/**
 * Base class for every service class in every module.
 *
 * A "service" here means an orchestration class that coordinates one or
 * more actions/models to fulfil a use case. This base class carries no
 * business logic of its own — it only offers the one piece of
 * infrastructure practically every service ends up needing: running a unit
 * of work inside a database transaction.
 */
abstract class BaseService
{
    /**
     * Run the given callback inside a database transaction.
     */
    protected function transaction(\Closure $callback): mixed
    {
        return DB::transaction($callback);
    }
}
