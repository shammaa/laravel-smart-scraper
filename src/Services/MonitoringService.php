<?php

namespace Shammaa\LaravelSmartScraper\Services;

use Illuminate\Support\Facades\Log;

class MonitoringService
{
    protected bool $enabled;
    protected string $logChannel;
    protected bool $trackMetrics;

    public function __construct(bool $enabled = true, string $logChannel = 'stack', bool $trackMetrics = true)
    {
        $this->enabled = $enabled;
        $this->logChannel = $logChannel;
        $this->trackMetrics = $trackMetrics;
    }

    /**
     * Log scraping start.
     */
    public function logStart(string $url, array $options = []): void
    {
        if (!$this->enabled) {
            return;
        }

        Log::channel($this->logChannel)->info('Scraping started', [
            'url' => $url,
            'options' => $options,
            'timestamp' => now()->toIso8601String(),
        ]);
    }

    /**
     * Log scraping success.
     */
    public function logSuccess(string $url, float $duration, int $statusCode = 200): void
    {
        if (!$this->enabled) {
            return;
        }

        Log::channel($this->logChannel)->info('Scraping completed', [
            'url' => $url,
            'duration' => round($duration, 2) . 's',
            'status_code' => $statusCode,
            'timestamp' => now()->toIso8601String(),
        ]);
    }

    /**
     * Log scraping error.
     */
    public function logError(string $url, string $error, float $duration = 0): void
    {
        if (!$this->enabled) {
            return;
        }

        Log::channel($this->logChannel)->error('Scraping failed', [
            'url' => $url,
            'error' => $error,
            'duration' => round($duration, 2) . 's',
            'timestamp' => now()->toIso8601String(),
        ]);
    }

    /**
     * Track metrics.
     */
    public function trackMetric(string $metric, float $value, array $tags = []): void
    {
        if (!$this->enabled || !$this->trackMetrics) {
            return;
        }

        // You can integrate with monitoring services like Prometheus, StatsD, etc.
        Log::channel($this->logChannel)->debug('Metric tracked', [
            'metric' => $metric,
            'value' => $value,
            'tags' => $tags,
        ]);
    }
}

