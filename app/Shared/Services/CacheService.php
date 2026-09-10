<?php

declare(strict_types=1);

namespace App\Shared\Services;

use Illuminate\Support\Facades\Cache;

/**
 * Centralizes cache reads/writes so no module calls the `Cache` facade
 * directly with its own ad-hoc key format or TTL convention.
 *
 * This does not replace Laravel's cache system — it wraps it, so key
 * naming (`prefixed()`) and "remember" semantics are consistent across
 * every module, and a future project-wide change (e.g. adding a default
 * TTL, or swapping the store) is a single edit here.
 */
class CacheService
{
    /**
     * Default number of seconds a cached value is kept, when a caller
     * doesn't specify one.
     */
    protected int $defaultTtl = 3600;

    public function get(string $key, mixed $default = null): mixed
    {
        return Cache::get($key, $default);
    }

    public function put(string $key, mixed $value, ?int $ttl = null): bool
    {
        return Cache::put($key, $value, $ttl ?? $this->defaultTtl);
    }

    /**
     * Get the value for a key, computing and storing it via the callback
     * if it isn't already cached.
     */
    public function remember(string $key, \Closure $callback, ?int $ttl = null): mixed
    {
        return Cache::remember($key, $ttl ?? $this->defaultTtl, $callback);
    }

    /**
     * Get the value for a key, computing and storing it forever via the
     * callback if it isn't already cached.
     */
    public function rememberForever(string $key, \Closure $callback): mixed
    {
        return Cache::rememberForever($key, $callback);
    }

    public function forget(string $key): bool
    {
        return Cache::forget($key);
    }

    public function has(string $key): bool
    {
        return Cache::has($key);
    }

    /**
     * Build a consistent, namespaced cache key from parts, e.g.
     * `prefixed('order', 42, 'items')` => `"order:42:items"`.
     */
    public function prefixed(string ...$parts): string
    {
        return implode(':', $parts);
    }

    /**
     * Flush the entire cache store. Reserved for maintenance/console use
     * — modules should prefer `forget()` on their own keys.
     */
    public function flush(): bool
    {
        return Cache::flush();
    }
}
