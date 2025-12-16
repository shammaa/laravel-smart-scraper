<?php

namespace Shammaa\LaravelSmartScraper\Services;

use Shammaa\LaravelSmartScraper\Exceptions\ScrapingException;
use Symfony\Component\Process\Process;
use Illuminate\Support\Facades\File;

class PuppeteerService
{
    protected string $nodePath;
    protected string $scriptPath;
    protected int $timeout;
    protected bool $headless;
    protected array $args;

    public function __construct(
        string $nodePath = 'node',
        string $scriptPath = '',
        int $timeout = 30000,
        bool $headless = true,
        array $args = []
    ) {
        $this->nodePath = $nodePath;
        
        // If script path is not provided, use default
        if (empty($scriptPath)) {
            $scriptPath = __DIR__ . '/../../resources/js/scraper.js';
        }
        
        // Check if script exists
        if (!File::exists($scriptPath)) {
            throw new ScrapingException("Puppeteer script not found: {$scriptPath}");
        }
        
        $this->scriptPath = $scriptPath;
        $this->timeout = $timeout;
        $this->headless = $headless;
        $this->args = $args;
    }

    /**
     * Execute Puppeteer script.
     */
    public function execute(string $url, array $options = []): array
    {
        $command = [
            $this->nodePath,
            $this->scriptPath,
            $url,
            json_encode($options),
        ];

        $process = new Process($command);
        $process->setTimeout($this->timeout / 1000);
        $process->run();

        if (!$process->isSuccessful()) {
            throw new ScrapingException(
                "Puppeteer execution failed: " . $process->getErrorOutput()
            );
        }

        $output = $process->getOutput();
        $data = json_decode($output, true);

        if (json_last_error() !== JSON_ERROR_NONE) {
            throw new ScrapingException(
                "Failed to parse Puppeteer output: " . json_last_error_msg()
            );
        }

        return $data;
    }
}

