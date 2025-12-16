<?php

namespace Shammaa\LaravelSmartScraper;

use Shammaa\LaravelSmartScraper\Builders\ScraperBuilder;
use Shammaa\LaravelSmartScraper\Services\SiteDetectorService;
use Shammaa\LaravelSmartScraper\Services\SmartSelectorService;
use Symfony\Component\DomCrawler\Crawler;

abstract class Scraper
{
    protected ?Crawler $crawler = null;
    protected array $data = [];
    protected ?string $siteType = null;
    protected ?SmartSelectorService $smartSelector = null;

    /**
     * Create a new scraper instance.
     */
    public static function scrape(string $url): ScraperBuilder
    {
        $config = config('smart-scraper');
        
        $builder = new ScraperBuilder($url);
        $builder->using(static::class);
        
        // Set default services
        $builder->setCacheService(new \Shammaa\LaravelSmartScraper\Services\CacheService(
            $config['cache']['prefix'],
            $config['cache']['ttl']
        ));

        if ($config['rate_limit']['enabled']) {
            $builder->setRateLimiterService(new \Shammaa\LaravelSmartScraper\Services\RateLimiterService(
                'smart_scraper:' . md5($url),
                $config['rate_limit']['max_requests'],
                $config['rate_limit']['per_seconds']
            ));
        }

        $builder->setUserAgentService(new \Shammaa\LaravelSmartScraper\Services\UserAgentService(
            $config['user_agent']['agents'],
            $config['user_agent']['rotation_enabled']
        ));

        $builder->setPuppeteerService(new \Shammaa\LaravelSmartScraper\Services\PuppeteerService(
            $config['puppeteer']['node_path'],
            $config['puppeteer']['script_path'],
            $config['puppeteer']['timeout'],
            $config['puppeteer']['headless'],
            $config['puppeteer']['args']
        ));

        if ($config['monitoring']['enabled']) {
            $builder->setMonitoringService(new \Shammaa\LaravelSmartScraper\Services\MonitoringService(
                $config['monitoring']['enabled'],
                $config['monitoring']['log_channel'],
                $config['monitoring']['track_metrics']
            ));
        }

        // Set default retry
        if ($config['retry']['enabled']) {
            $builder->retry(
                $config['retry']['max_attempts'],
                $config['retry']['initial_delay']
            );
        }

        return $builder;
    }

    /**
     * Handle the scraping logic.
     * This method should be implemented by child classes.
     */
    abstract protected function handle(): array;

    /**
     * Process the scraped data.
     */
    public function process(string $html, array $options = []): array
    {
        $this->crawler = new Crawler($html);
        
        // Auto-detect site type if URL is provided
        if (isset($options['url'])) {
            $siteDetector = new SiteDetectorService();
            $this->siteType = $siteDetector->detect($options['url'], $html);
        }
        
        // Initialize smart selector service
        $this->smartSelector = new SmartSelectorService($this->crawler, $this->siteType);
        
        $this->data = $this->handle();

        return $this->data;
    }

    /**
     * Get crawler instance.
     */
    protected function getCrawler(): Crawler
    {
        if (!$this->crawler) {
            throw new \RuntimeException('Crawler not initialized. Call process() first.');
        }

        return $this->crawler;
    }

    /**
     * Get smart selector service.
     */
    protected function smart(): SmartSelectorService
    {
        if (!$this->smartSelector) {
            throw new \RuntimeException('Smart selector not initialized. Call process() first.');
        }

        return $this->smartSelector;
    }

    /**
     * Get detected site type.
     */
    protected function getSiteType(): ?string
    {
        return $this->siteType;
    }

    /**
     * Set site type manually.
     */
    protected function setSiteType(?string $siteType): void
    {
        $this->siteType = $siteType;
        if ($this->smartSelector) {
            $this->smartSelector->setSiteType($siteType);
        }
    }
}

