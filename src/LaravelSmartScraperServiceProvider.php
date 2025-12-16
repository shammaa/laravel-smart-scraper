<?php

namespace Shammaa\LaravelSmartScraper;

use Illuminate\Support\ServiceProvider;

class LaravelSmartScraperServiceProvider extends ServiceProvider
{
    /**
     * Register services.
     */
    public function register(): void
    {
        $this->mergeConfigFrom(
            __DIR__ . '/../config/smart-scraper.php',
            'smart-scraper'
        );
    }

    /**
     * Bootstrap services.
     */
    public function boot(): void
    {
        $this->publishes([
            __DIR__ . '/../config/smart-scraper.php' => config_path('smart-scraper.php'),
        ], 'smart-scraper-config');

        if ($this->app->runningInConsole()) {
            $this->commands([
                \Shammaa\LaravelSmartScraper\Commands\MakeScraperCommand::class,
                \Shammaa\LaravelSmartScraper\Commands\ListScrapersCommand::class,
                \Shammaa\LaravelSmartScraper\Commands\TestScraperCommand::class,
            ]);
        }
    }
}

