<?php

namespace Shammaa\LaravelSmartScraper\Commands;

use Illuminate\Console\Command;
use Illuminate\Support\Facades\File;

class MakeScraperCommand extends Command
{
    protected $signature = 'make:scraper {name : The name of the scraper class} {--smart : Use smart selectors template}';
    protected $description = 'Create a new scraper class';

    public function handle(): int
    {
        $name = $this->argument('name');
        $className = class_basename($name);
        $namespace = $this->getNamespace($name);
        $path = $this->getPath($name);

        if (File::exists($path)) {
            $this->error("Scraper {$name} already exists!");
            return 1;
        }

        $stubFile = $this->option('smart') 
            ? __DIR__ . '/../../stubs/scraper-smart.stub'
            : __DIR__ . '/../../stubs/scraper.stub';
            
        $stub = File::get($stubFile);
        $stub = str_replace('{{namespace}}', $namespace, $stub);
        $stub = str_replace('{{class}}', $className, $stub);

        File::ensureDirectoryExists(dirname($path));
        File::put($path, $stub);

        $this->info("Scraper created successfully: {$path}");

        return 0;
    }

    protected function getNamespace(string $name): string
    {
        $namespace = str_replace('/', '\\', $name);
        $namespace = 'App\\Scrapers\\' . $namespace;
        return rtrim($namespace, '\\');
    }

    protected function getPath(string $name): string
    {
        $name = str_replace('\\', '/', $name);
        $name = str_replace('App/Scrapers/', '', $name);
        return app_path("Scrapers/{$name}.php");
    }
}

