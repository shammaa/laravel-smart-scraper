<?php

namespace Shammaa\LaravelSmartScraper\Services;

use Illuminate\Support\Facades\Cache;

class RateLimiterService
{
    protected string $key;
    protected int $maxRequests;
    protected int $perSeconds;

    public function __construct(string $key, int $maxRequests, int $perSeconds)
    {
        $this->key = $key;
        $this->maxRequests = $maxRequests;
        $this->perSeconds = $perSeconds;
    }

    /**
     * Check if request is allowed.
     */
    public function allow(): bool
    {
        $count = Cache::get($this->key, 0);

        if ($count >= $this->maxRequests) {
            return false;
        }

        Cache::put($this->key, $count + 1, $this->perSeconds);

        return true;
    }

    /**
     * Get remaining requests.
     */
    public function remaining(): int
    {
        $count = Cache::get($this->key, 0);
        return max(0, $this->maxRequests - $count);
    }

    /**
     * Reset the rate limiter.
     */
    public function reset(): void
    {
        Cache::forget($this->key);
    }
}

