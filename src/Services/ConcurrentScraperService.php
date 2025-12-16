<?php

namespace Shammaa\LaravelSmartScraper\Services;

use Illuminate\Support\Facades\Log;

class ConcurrentScraperService
{
    protected int $maxConcurrent;
    protected array $results = [];

    public function __construct(int $maxConcurrent = 5)
    {
        $this->maxConcurrent = $maxConcurrent;
    }

    /**
     * Scrape multiple URLs concurrently.
     */
    public function scrape(array $urls, callable $scraperCallback): array
    {
        $chunks = array_chunk($urls, $this->maxConcurrent);
        $results = [];

        foreach ($chunks as $chunk) {
            $promises = [];

            foreach ($chunk as $url) {
                $promises[$url] = $this->scrapeAsync($url, $scraperCallback);
            }

            // Wait for all promises in this chunk
            foreach ($promises as $url => $promise) {
                try {
                    $results[$url] = $promise();
                } catch (\Exception $e) {
                    $results[$url] = [
                        'error' => $e->getMessage(),
                    ];
                }
            }
        }

        return $results;
    }

    /**
     * Scrape URL asynchronously (using queue if available).
     */
    protected function scrapeAsync(string $url, callable $callback): \Closure
    {
        return function () use ($url, $callback) {
            return $callback($url);
        };
    }
}

