<?php

namespace Shammaa\LaravelSmartScraper\Facades;

use Illuminate\Support\Facades\Facade;

/**
 * @method static \Shammaa\LaravelSmartScraper\Builders\ScraperBuilder scrape(string $url)
 */
class SmartScraper extends Facade
{
    /**
     * Get the registered name of the component.
     */
    protected static function getFacadeAccessor(): string
    {
        return 'smart-scraper';
    }
}

