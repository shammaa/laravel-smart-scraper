<?php

return [
    /*
    |--------------------------------------------------------------------------
    | Default Cache Driver
    |--------------------------------------------------------------------------
    |
    | This option controls the default cache driver that will be used for
    | storing scraped data. You may set this to any of the cache drivers
    | supported by Laravel.
    |
    */
    'cache' => [
        'driver' => env('SMART_SCRAPER_CACHE_DRIVER', 'file'),
        'ttl' => env('SMART_SCRAPER_CACHE_TTL', 3600), // 1 hour
        'prefix' => 'smart_scraper',
    ],

    /*
    |--------------------------------------------------------------------------
    | Rate Limiting
    |--------------------------------------------------------------------------
    |
    | Configure rate limiting to prevent overwhelming target websites.
    | This helps avoid getting blocked or banned.
    |
    */
    'rate_limit' => [
        'enabled' => env('SMART_SCRAPER_RATE_LIMIT_ENABLED', true),
        'max_requests' => env('SMART_SCRAPER_MAX_REQUESTS', 10),
        'per_seconds' => env('SMART_SCRAPER_PER_SECONDS', 60),
    ],

    /*
    |--------------------------------------------------------------------------
    | Puppeteer Configuration
    |--------------------------------------------------------------------------
    |
    | Configuration for Puppeteer Node.js script execution.
    |
    */
    'puppeteer' => [
        'node_path' => env('NODE_PATH', 'node'),
        'script_path' => __DIR__ . '/../resources/js/scraper.js',
        'timeout' => env('SMART_SCRAPER_TIMEOUT', 30000), // 30 seconds
        'headless' => env('SMART_SCRAPER_HEADLESS', true),
        'args' => [
            '--no-sandbox',
            '--disable-setuid-sandbox',
            '--disable-dev-shm-usage',
            '--disable-accelerated-2d-canvas',
            '--disable-gpu',
        ],
    ],

    /*
    |--------------------------------------------------------------------------
    | User-Agent Rotation
    |--------------------------------------------------------------------------
    |
    | Rotate user agents to avoid detection. If enabled, a random user agent
    | will be selected from the list below for each request.
    |
    */
    'user_agent' => [
        'rotation_enabled' => env('SMART_SCRAPER_UA_ROTATION', true),
        'agents' => [
            'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/120.0.0.0 Safari/537.36',
            'Mozilla/5.0 (Macintosh; Intel Mac OS X 10_15_7) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/120.0.0.0 Safari/537.36',
            'Mozilla/5.0 (X11; Linux x86_64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/120.0.0.0 Safari/537.36',
            'Mozilla/5.0 (Windows NT 10.0; Win64; x64; rv:121.0) Gecko/20100101 Firefox/121.0',
            'Mozilla/5.0 (Macintosh; Intel Mac OS X 10.15; rv:121.0) Gecko/20100101 Firefox/121.0',
            'Mozilla/5.0 (X11; Linux x86_64; rv:121.0) Gecko/20100101 Firefox/121.0',
        ],
    ],

    /*
    |--------------------------------------------------------------------------
    | Retry Configuration
    |--------------------------------------------------------------------------
    |
    | Automatic retry logic with exponential backoff.
    |
    */
    'retry' => [
        'enabled' => env('SMART_SCRAPER_RETRY_ENABLED', true),
        'max_attempts' => env('SMART_SCRAPER_MAX_ATTEMPTS', 3),
        'initial_delay' => env('SMART_SCRAPER_INITIAL_DELAY', 1), // seconds
        'max_delay' => env('SMART_SCRAPER_MAX_DELAY', 60), // seconds
        'backoff_multiplier' => env('SMART_SCRAPER_BACKOFF_MULTIPLIER', 2),
        'retryable_status_codes' => [408, 429, 500, 502, 503, 504],
    ],

    /*
    |--------------------------------------------------------------------------
    | Queue Configuration
    |--------------------------------------------------------------------------
    |
    | Queue settings for async scraping.
    |
    */
    'queue' => [
        'enabled' => env('SMART_SCRAPER_QUEUE_ENABLED', false),
        'connection' => env('SMART_SCRAPER_QUEUE_CONNECTION', 'default'),
        'queue' => env('SMART_SCRAPER_QUEUE_NAME', 'scraping'),
    ],

    /*
    |--------------------------------------------------------------------------
    | Concurrent Scraping
    |--------------------------------------------------------------------------
    |
    | Settings for concurrent scraping of multiple URLs.
    |
    */
    'concurrent' => [
        'enabled' => env('SMART_SCRAPER_CONCURRENT_ENABLED', true),
        'max_concurrent' => env('SMART_SCRAPER_MAX_CONCURRENT', 5),
    ],

    /*
    |--------------------------------------------------------------------------
    | Monitoring & Logging
    |--------------------------------------------------------------------------
    |
    | Enable monitoring and detailed logging of scraping activities.
    |
    */
    'monitoring' => [
        'enabled' => env('SMART_SCRAPER_MONITORING_ENABLED', true),
        'log_channel' => env('SMART_SCRAPER_LOG_CHANNEL', 'stack'),
        'track_metrics' => env('SMART_SCRAPER_TRACK_METRICS', true),
    ],

    /*
    |--------------------------------------------------------------------------
    | Screenshot & PDF
    |--------------------------------------------------------------------------
    |
    | Configuration for screenshot and PDF generation.
    |
    */
    'screenshot' => [
        'enabled' => env('SMART_SCRAPER_SCREENSHOT_ENABLED', false),
        'storage_disk' => env('SMART_SCRAPER_SCREENSHOT_DISK', 'local'),
        'path' => env('SMART_SCRAPER_SCREENSHOT_PATH', 'screenshots'),
        'full_page' => env('SMART_SCRAPER_SCREENSHOT_FULL_PAGE', true),
    ],

    'pdf' => [
        'enabled' => env('SMART_SCRAPER_PDF_ENABLED', false),
        'storage_disk' => env('SMART_SCRAPER_PDF_DISK', 'local'),
        'path' => env('SMART_SCRAPER_PDF_PATH', 'pdfs'),
        'format' => env('SMART_SCRAPER_PDF_FORMAT', 'A4'),
    ],

    /*
    |--------------------------------------------------------------------------
    | Schema Validation
    |--------------------------------------------------------------------------
    |
    | Enable schema validation for extracted data.
    |
    */
    'validation' => [
        'enabled' => env('SMART_SCRAPER_VALIDATION_ENABLED', true),
        'strict_mode' => env('SMART_SCRAPER_STRICT_MODE', false),
    ],

    /*
    |--------------------------------------------------------------------------
    | Site Profiles
    |--------------------------------------------------------------------------
    |
    | Define site profiles for automatic detection and smart selectors.
    | Each profile contains URL patterns, HTML patterns, and selectors.
    |
    */
    'site_profiles' => [
        // Example: Amazon
        'amazon' => [
            'url_patterns' => [
                '/amazon\.(com|co\.uk|de|fr|it|es|ca|com\.au)/',
            ],
            'html_patterns' => [
                '#nav-logo' => null,
                '[data-asin]' => null,
            ],
            'selectors' => [
                'title' => [
                    '#productTitle',
                    'h1.a-size-large',
                    'h1',
                ],
                'price' => [
                    '.a-price .a-offscreen',
                    '#priceblock_dealprice',
                    '#priceblock_saleprice',
                    '.a-price-whole',
                ],
                'image' => [
                    '#landingImage',
                    '#imgBlkFront',
                    '#main-image',
                ],
            ],
        ],

        // Example: eBay
        'ebay' => [
            'url_patterns' => [
                '/ebay\.(com|co\.uk|de|fr|it|es|ca|com\.au)/',
            ],
            'html_patterns' => [
                '#gh-logo' => null,
                '[data-testid="x-item-title-label"]' => null,
            ],
            'selectors' => [
                'title' => [
                    'h1[data-testid="x-item-title-label"]',
                    'h1.it-ttl',
                    'h1',
                ],
                'price' => [
                    '.notranslate',
                    '.u-flL.condText',
                    '.u-flL',
                ],
                'image' => [
                    '#icImg',
                    '#mainImgHldr img',
                    '.img img',
                ],
            ],
        ],

        // Example: Generic E-commerce
        'ecommerce' => [
            'url_patterns' => [],
            'html_patterns' => [
                '.product' => null,
                '[itemtype*="Product"]' => null,
            ],
            'selectors' => [
                'title' => [
                    'h1.product-title',
                    'h1',
                    '.product-name',
                    '[itemprop="name"]',
                ],
                'price' => [
                    '.price',
                    '.product-price',
                    '[itemprop="price"]',
                    '.amount',
                ],
                'image' => [
                    '.product-image img',
                    '.product-gallery img',
                    '[itemprop="image"]',
                    'img.main-image',
                ],
            ],
        ],
    ],
];

