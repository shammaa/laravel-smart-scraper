<?php

namespace Shammaa\LaravelSmartScraper\Builders;

use Shammaa\LaravelSmartScraper\Contracts\MiddlewareInterface;
use Shammaa\LaravelSmartScraper\Services\CacheService;
use Shammaa\LaravelSmartScraper\Services\MonitoringService;
use Shammaa\LaravelSmartScraper\Services\PuppeteerService;
use Shammaa\LaravelSmartScraper\Services\RateLimiterService;
use Shammaa\LaravelSmartScraper\Services\UserAgentService;
use Symfony\Component\DomCrawler\Crawler;

class ScraperBuilder
{
    protected string $url;
    protected array $options = [];
    protected ?CacheService $cache = null;
    protected ?RateLimiterService $rateLimiter = null;
    protected ?UserAgentService $userAgent = null;
    protected ?PuppeteerService $puppeteer = null;
    protected ?MonitoringService $monitoring = null;
    protected array $middleware = [];
    protected bool $useCache = true;
    protected bool $useRateLimit = true;
    protected int $timeout = 30000;
    protected ?string $proxy = null;
    protected ?string $proxyUser = null;
    protected ?string $proxyPass = null;
    protected array $headers = [];
    protected int $retryAttempts = 0;
    protected int $retryDelay = 1;
    protected bool $screenshot = false;
    protected bool $pdf = false;
    protected ?string $screenshotPath = null;
    protected ?string $pdfPath = null;
    protected ?\Closure $validator = null;
    protected ?string $scraperClass = null;

    public function __construct(string $url)
    {
        $this->url = $url;
    }

    /**
     * Set scraper class to use for processing HTML.
     */
    public function using(string $scraperClass): self
    {
        $this->scraperClass = $scraperClass;
        return $this;
    }

    /**
     * Set timeout in milliseconds.
     */
    public function timeout(int $timeout): self
    {
        $this->timeout = $timeout;
        return $this;
    }

    /**
     * Set proxy.
     */
    public function proxy(string $proxy, ?string $username = null, ?string $password = null): self
    {
        $this->proxy = $proxy;
        $this->proxyUser = $username;
        $this->proxyPass = $password;
        return $this;
    }

    /**
     * Set custom headers.
     */
    public function headers(array $headers): self
    {
        $this->headers = array_merge($this->headers, $headers);
        return $this;
    }

    /**
     * Set retry configuration.
     */
    public function retry(int $attempts, int $delay = 1): self
    {
        $this->retryAttempts = $attempts;
        $this->retryDelay = $delay;
        return $this;
    }

    /**
     * Enable/disable cache.
     */
    public function cache(bool $enabled = true): self
    {
        $this->useCache = $enabled;
        return $this;
    }

    /**
     * Enable/disable rate limiting.
     */
    public function rateLimit(bool $enabled = true): self
    {
        $this->useRateLimit = $enabled;
        return $this;
    }

    /**
     * Enable screenshot.
     */
    public function screenshot(bool $enabled = true, ?string $path = null): self
    {
        $this->screenshot = $enabled;
        $this->screenshotPath = $path;
        return $this;
    }

    /**
     * Enable PDF generation.
     */
    public function pdf(bool $enabled = true, ?string $path = null): self
    {
        $this->pdf = $enabled;
        $this->pdfPath = $path;
        return $this;
    }

    /**
     * Add middleware.
     */
    public function middleware(MiddlewareInterface $middleware): self
    {
        $this->middleware[] = $middleware;
        return $this;
    }

    /**
     * Set validator closure.
     */
    public function validate(\Closure $validator): self
    {
        $this->validator = $validator;
        return $this;
    }

    /**
     * Set services.
     */
    public function setCacheService(CacheService $cache): self
    {
        $this->cache = $cache;
        return $this;
    }

    public function setRateLimiterService(RateLimiterService $rateLimiter): self
    {
        $this->rateLimiter = $rateLimiter;
        return $this;
    }

    public function setUserAgentService(UserAgentService $userAgent): self
    {
        $this->userAgent = $userAgent;
        return $this;
    }

    public function setPuppeteerService(PuppeteerService $puppeteer): self
    {
        $this->puppeteer = $puppeteer;
        return $this;
    }

    public function setMonitoringService(MonitoringService $monitoring): self
    {
        $this->monitoring = $monitoring;
        return $this;
    }

    /**
     * Execute scraping.
     */
    public function run(): array
    {
        $startTime = microtime(true);

        // Apply middleware
        $options = $this->applyMiddleware();

        // Check cache
        if ($this->useCache && $this->cache) {
            $cacheKey = $this->cache->key($this->url, $options);
            if ($this->cache->has($cacheKey)) {
                $data = $this->cache->get($cacheKey);
                if ($this->monitoring) {
                    $this->monitoring->logSuccess($this->url, microtime(true) - $startTime);
                }
                return $data;
            }
        }

        // Check rate limit
        if ($this->useRateLimit && $this->rateLimiter && !$this->rateLimiter->allow()) {
            throw new \Exception('Rate limit exceeded');
        }

        // Log start
        if ($this->monitoring) {
            $this->monitoring->logStart($this->url, $options);
        }

        // Execute with retry
        $data = $this->executeWithRetry($options);

        // Validate data
        if ($this->validator) {
            $validator = $this->validator;
            if (!$validator($data)) {
                throw new \Exception('Data validation failed');
            }
        }

        // Store in cache
        if ($this->useCache && $this->cache) {
            $cacheKey = $this->cache->key($this->url, $options);
            $this->cache->put($cacheKey, $data);
        }

        // Log success
        if ($this->monitoring) {
            $duration = microtime(true) - $startTime;
            $this->monitoring->logSuccess($this->url, $duration);
            $this->monitoring->trackMetric('scraping.duration', $duration);
        }

        return $data;
    }

    /**
     * Apply middleware.
     */
    protected function applyMiddleware(): array
    {
        $options = $this->options;

        foreach ($this->middleware as $middleware) {
            $options = $middleware->handle($options);
        }

        return $options;
    }

    /**
     * Execute with retry logic.
     */
    protected function executeWithRetry(array $options): array
    {
        $attempt = 0;
        $lastException = null;

        while ($attempt <= $this->retryAttempts) {
            try {
                return $this->execute($options);
            } catch (\Exception $e) {
                $lastException = $e;
                $attempt++;

                if ($attempt <= $this->retryAttempts) {
                    $delay = $this->retryDelay * pow(2, $attempt - 1); // Exponential backoff
                    sleep($delay);
                }
            }
        }

        if ($this->monitoring) {
            $this->monitoring->logError($this->url, $lastException->getMessage());
        }

        throw $lastException;
    }

    /**
     * Execute Puppeteer.
     */
    protected function execute(array $options): array
    {
        if (!$this->puppeteer) {
            throw new \Exception('Puppeteer service not configured');
        }

        $puppeteerOptions = [
            'timeout' => $this->timeout,
            'url' => $this->url, // Pass URL for site detection
            'proxy' => $this->proxy,
            'proxyAuth' => $this->proxyUser && $this->proxyPass ? [
                'username' => $this->proxyUser,
                'password' => $this->proxyPass,
            ] : null,
            'headers' => $this->headers,
            'screenshot' => $this->screenshot,
            'pdf' => $this->pdf,
            'screenshotPath' => $this->screenshotPath,
            'pdfPath' => $this->pdfPath,
        ];

        if ($this->userAgent) {
            $puppeteerOptions['userAgent'] = $this->userAgent->get();
        }

        $puppeteerData = $this->puppeteer->execute($this->url, array_merge($options, $puppeteerOptions));

        // If scraper class is set, process HTML with it
        if ($this->scraperClass && isset($puppeteerData['html'])) {
            if (!class_exists($this->scraperClass)) {
                throw new \Exception("Scraper class not found: {$this->scraperClass}");
            }
            
            $scraper = new $this->scraperClass();
            $processedData = $scraper->process($puppeteerData['html'], $options);
            
            // Merge processed data with Puppeteer metadata
            // Return processed data as main result, with metadata in separate keys
            $metadata = [];
            foreach ($puppeteerData as $key => $value) {
                if ($key !== 'html') {
                    $metadata[$key] = $value;
                }
            }
            
            return array_merge([
                'data' => $processedData,
            ], $metadata);
        }

        return $puppeteerData;
    }

    /**
     * Get crawler instance from HTML.
     */
    public function getCrawler(string $html): Crawler
    {
        return new Crawler($html);
    }
}

