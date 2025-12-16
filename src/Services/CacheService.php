<?php

namespace Shammaa\LaravelSmartScraper\Services;

use Illuminate\Support\Facades\Cache;

class CacheService
{
    protected string $prefix;
    protected int $ttl;

    public function __construct(string $prefix = 'smart_scraper', int $ttl = 3600)
    {
        $this->prefix = $prefix;
        $this->ttl = $ttl;
    }

    /**
     * Generate cache key from URL and options.
     */
    public function key(string $url, array $options = []): string
    {
        $optionsHash = md5(serialize($options));
        return "{$this->prefix}:{$optionsHash}:" . md5($url);
    }

    /**
     * Get cached data.
     */
    public function get(string $key)
    {
        return Cache::get($key);
    }

    /**
     * Store data in cache.
     */
    public function put(string $key, $value, ?int $ttl = null): void
    {
        Cache::put($key, $value, $ttl ?? $this->ttl);
    }

    /**
     * Check if key exists in cache.
     */
    public function has(string $key): bool
    {
        return Cache::has($key);
    }

    /**
     * Forget cached data.
     */
    public function forget(string $key): void
    {
        Cache::forget($key);
    }
}

