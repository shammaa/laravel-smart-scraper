<?php

namespace Shammaa\LaravelSmartScraper\Middleware;

use Shammaa\LaravelSmartScraper\Contracts\MiddlewareInterface;

class UserAgentMiddleware implements MiddlewareInterface
{
    protected string $userAgent;

    public function __construct(string $userAgent)
    {
        $this->userAgent = $userAgent;
    }

    public function handle(array $options): array
    {
        $options['userAgent'] = $this->userAgent;
        return $options;
    }
}

