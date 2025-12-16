<?php

namespace Shammaa\LaravelSmartScraper\Contracts;

interface MiddlewareInterface
{
    /**
     * Handle the request before scraping.
     *
     * @param  array  $options
     * @return array
     */
    public function handle(array $options): array;
}

