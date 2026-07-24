<?php

namespace App\Services;

use Illuminate\Support\Facades\Cache;
use Closure;

class CacheService
{
    /**
     * Cache helper method supporting configurable TTLs (in seconds).
     * Default TTL: 300 seconds (5 minutes).
     */
    public static function remember(string $key, int $ttlSeconds, Closure $callback)
    {
        return Cache::remember($key, $ttlSeconds, $callback);
    }

    /**
     * Flush cache for a specific key or pattern.
     */
    public static function forget(string $key): bool
    {
        return Cache::forget($key);
    }
}
