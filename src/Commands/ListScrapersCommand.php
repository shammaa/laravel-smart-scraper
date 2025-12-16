<?php

namespace Shammaa\LaravelSmartScraper\Commands;

use Illuminate\Console\Command;
use Illuminate\Support\Facades\File;

class ListScrapersCommand extends Command
{
    protected $signature = 'list:scrapers';
    protected $description = 'List all available scrapers';

    public function handle(): int
    {
        $scrapersPath = app_path('Scrapers');

        if (!File::exists($scrapersPath)) {
            $this->warn('No scrapers directory found.');
            return 0;
        }

        $scrapers = File::glob($scrapersPath . '/*.php');

        if (empty($scrapers)) {
            $this->warn('No scrapers found.');
            return 0;
        }

        $this->info('Available Scrapers:');
        $this->newLine();

        $rows = [];
        foreach ($scrapers as $scraper) {
            $className = File::name($scraper);
            $rows[] = [$className, $scraper];
        }

        $this->table(['Class Name', 'Path'], $rows);

        return 0;
    }
}

