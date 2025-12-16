<?php

namespace Shammaa\LaravelSmartScraper\Services;

use Shammaa\LaravelSmartScraper\Services\SiteDetectorService;
use Symfony\Component\DomCrawler\Crawler;

class SmartSelectorService
{
    protected ?string $siteType = null;
    protected array $selectors = [];
    protected Crawler $crawler;

    public function __construct(Crawler $crawler, ?string $siteType = null)
    {
        $this->crawler = $crawler;
        $this->siteType = $siteType;
    }

    /**
     * Smart extract - tries multiple selectors until one works.
     */
    public function extract(string $field, array $selectors, $default = ''): string
    {
        // If site type is known, try site-specific selectors first
        if ($this->siteType) {
            $siteSelectors = $this->getSiteSelectors($field);
            if (!empty($siteSelectors)) {
                $selectors = array_merge($siteSelectors, $selectors);
            }
        }

        // Try each selector
        foreach ($selectors as $selector) {
            try {
                $element = $this->crawler->filter($selector);
                
                if ($element->count() > 0) {
                    $value = $element->text('');
                    
                    if (!empty($value)) {
                        return trim($value);
                    }
                }
            } catch (\Exception $e) {
                // Continue to next selector
                continue;
            }
        }

        return $default;
    }

    /**
     * Smart extract attribute - tries multiple selectors.
     */
    public function extractAttribute(string $field, array $selectors, string $attribute = 'src', $default = ''): string
    {
        // If site type is known, try site-specific selectors first
        if ($this->siteType) {
            $siteSelectors = $this->getSiteSelectors($field);
            if (!empty($siteSelectors)) {
                $selectors = array_merge($siteSelectors, $selectors);
            }
        }

        // Try each selector
        foreach ($selectors as $selector) {
            try {
                $element = $this->crawler->filter($selector);
                
                if ($element->count() > 0) {
                    $value = $element->attr($attribute);
                    
                    if (!empty($value)) {
                        return trim($value);
                    }
                }
            } catch (\Exception $e) {
                // Continue to next selector
                continue;
            }
        }

        return $default;
    }

    /**
     * Smart extract multiple - extract array of values.
     */
    public function extractMultiple(string $field, array $selectors, callable $callback = null): array
    {
        // If site type is known, try site-specific selectors first
        if ($this->siteType) {
            $siteSelectors = $this->getSiteSelectors($field);
            if (!empty($siteSelectors)) {
                $selectors = array_merge($siteSelectors, $selectors);
            }
        }

        // Try each selector
        foreach ($selectors as $selector) {
            try {
                $elements = $this->crawler->filter($selector);
                
                if ($elements->count() > 0) {
                    $results = [];
                    
                    foreach ($elements as $element) {
                        $node = new Crawler($element);
                        
                        if ($callback) {
                            $results[] = $callback($node);
                        } else {
                            $results[] = trim($node->text(''));
                        }
                    }
                    
                    if (!empty($results)) {
                        return $results;
                    }
                }
            } catch (\Exception $e) {
                // Continue to next selector
                continue;
            }
        }

        return [];
    }

    /**
     * Get site-specific selectors for a field.
     */
    protected function getSiteSelectors(string $field): array
    {
        if (!$this->siteType) {
            return [];
        }

        $siteDetector = new SiteDetectorService();
        $profile = $siteDetector->getProfile($this->siteType);

        if ($profile && isset($profile['selectors'][$field])) {
            $selectors = $profile['selectors'][$field];
            return is_array($selectors) ? $selectors : [$selectors];
        }

        return [];
    }

    /**
     * Set site type.
     */
    public function setSiteType(?string $siteType): self
    {
        $this->siteType = $siteType;
        return $this;
    }
}

