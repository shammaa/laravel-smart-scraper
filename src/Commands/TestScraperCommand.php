<?php

namespace Shammaa\LaravelSmartScraper\Commands;

use Illuminate\Console\Command;

class TestScraperCommand extends Command
{
    protected $signature = 'scraper:test {scraper : The scraper class name} {url : The URL to scrape}';
    protected $description = 'Test a scraper with a given URL';

    public function handle(): int
    {
        $scraperClass = $this->argument('scraper');
        $url = $this->argument('url');

        if (!class_exists($scraperClass)) {
            $this->error("Scraper class {$scraperClass} not found!");
            return 1;
        }

        $this->info("Testing scraper: {$scraperClass}");
        $this->info("URL: {$url}");
        $this->newLine();

        try {
            $startTime = microtime(true);
            $data = $scraperClass::scrape($url)->run();
            $duration = microtime(true) - $startTime;

            $this->info("✅ Scraping completed in " . round($duration, 2) . " seconds");
            $this->newLine();
            $this->line(json_encode($data, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE));

            return 0;
        } catch (\Exception $e) {
            $this->error("❌ Scraping failed: " . $e->getMessage());
            return 1;
        }
    }
}

