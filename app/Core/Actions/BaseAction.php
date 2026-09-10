<?php

namespace App\Core\Actions;

/**
 * Base class for every single-purpose Action in every module.
 *
 * An Action represents one use case (e.g. "place an order"). Standardizing
 * on a single public `handle()` entrypoint means every action in the
 * project is invokable the same way, and can be called via Laravel's
 * automatic `__invoke` resolution (`app(SomeAction::class)` or
 * `SomeAction::class` as a controller action) without each action
 * re-deciding its own calling convention.
 *
 * This class defines the contract only — it has no shared behavior to
 * inject, because an action's logic is, by definition, unique to itself.
 */
abstract class BaseAction
{
    /**
     * Execute the action.
     */
    abstract public function handle(mixed ...$arguments): mixed;

    public function __invoke(mixed ...$arguments): mixed
    {
        return $this->handle(...$arguments);
    }
}
