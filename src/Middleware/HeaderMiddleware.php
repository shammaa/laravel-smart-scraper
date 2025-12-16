<?php

namespace Shammaa\LaravelSmartScraper\Middleware;

use Shammaa\LaravelSmartScraper\Contracts\MiddlewareInterface;

class HeaderMiddleware implements MiddlewareInterface
{
    protected array $headers;

    public function __construct(array $headers)
    {
        $this->headers = $headers;
    }

    public function handle(array $options): array
    {
        $options['headers'] = array_merge($options['headers'] ?? [], $this->headers);
        return $options;
    }
}

