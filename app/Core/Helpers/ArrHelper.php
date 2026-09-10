<?php

declare(strict_types=1);

namespace App\Core\Helpers;

/**
 * Small array utilities that come up across modules but aren't already
 * covered by Laravel's own `Illuminate\Support\Arr`.
 *
 * Anything Laravel's `Arr` helper already does belongs to `Arr::`, not
 * here — this class only holds what's missing from it.
 */
final class ArrHelper
{
    /**
     * Wrap a single value into an array, unless it already is one.
     *
     * Unlike `Arr::wrap()`, `null` stays an empty array rather than
     * `[null]`, which is the more useful default when normalizing
     * "one id or many ids"-style input.
     *
     * @return array<int, mixed>
     */
    public static function wrap(mixed $value): array
    {
        if ($value === null) {
            return [];
        }

        return is_array($value) ? $value : [$value];
    }

    /**
     * Split an array into [passing, failing] using a predicate.
     *
     * @param array<int|string, mixed> $items
     * @return array{0: array<int|string, mixed>, 1: array<int|string, mixed>}
     */
    public static function partition(array $items, \Closure $predicate): array
    {
        $pass = [];
        $fail = [];

        foreach ($items as $key => $item) {
            if ($predicate($item, $key)) {
                $pass[$key] = $item;
            } else {
                $fail[$key] = $item;
            }
        }

        return [$pass, $fail];
    }
}
