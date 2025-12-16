<?php

namespace Shammaa\LaravelSmartScraper\Services;

use Symfony\Component\DomCrawler\Crawler;

class SiteDetectorService
{
    protected array $siteProfiles = [];

    public function __construct()
    {
        $this->loadSiteProfiles();
    }

    /**
     * Detect site type from URL or HTML.
     */
    public function detect(string $url, ?string $html = null): ?string
    {
        // First, try to detect from URL patterns
        $siteType = $this->detectFromUrl($url);
        
        if ($siteType) {
            return $siteType;
        }

        // If HTML is provided, detect from HTML patterns
        if ($html) {
            return $this->detectFromHtml($html);
        }

        return null;
    }

    /**
     * Detect site from URL patterns.
     */
    protected function detectFromUrl(string $url): ?string
    {
        foreach ($this->siteProfiles as $siteType => $profile) {
            if (isset($profile['url_patterns'])) {
                foreach ($profile['url_patterns'] as $pattern) {
                    if (preg_match($pattern, $url)) {
                        return $siteType;
                    }
                }
            }
        }

        return null;
    }

    /**
     * Detect site from HTML patterns.
     */
    protected function detectFromHtml(string $html): ?string
    {
        $crawler = new Crawler($html);

        foreach ($this->siteProfiles as $siteType => $profile) {
            if (isset($profile['html_patterns'])) {
                $matched = true;
                
                foreach ($profile['html_patterns'] as $selector => $expectedValue) {
                    try {
                        $element = $crawler->filter($selector);
                        
                        if ($element->count() === 0) {
                            $matched = false;
                            break;
                        }

                        // If expected value is provided, check if it matches
                        if ($expectedValue !== null) {
                            $actualValue = $element->attr('class') ?? $element->text();
                            if (stripos($actualValue, $expectedValue) === false) {
                                $matched = false;
                                break;
                            }
                        }
                    } catch (\Exception $e) {
                        $matched = false;
                        break;
                    }
                }

                if ($matched) {
                    return $siteType;
                }
            }
        }

        return null;
    }

    /**
     * Get site profile.
     */
    public function getProfile(string $siteType): ?array
    {
        return $this->siteProfiles[$siteType] ?? null;
    }

    /**
     * Register a site profile.
     */
    public function registerProfile(string $siteType, array $profile): void
    {
        $this->siteProfiles[$siteType] = $profile;
    }

    /**
     * Get all registered profiles.
     */
    public function getProfiles(): array
    {
        return $this->siteProfiles;
    }

    /**
     * Load site profiles from config.
     */
    protected function loadSiteProfiles(): void
    {
        $profiles = config('smart-scraper.site_profiles', []);

        foreach ($profiles as $siteType => $profile) {
            $this->registerProfile($siteType, $profile);
        }
    }
}

