<?php

namespace Shammaa\LaravelSmartScraper\Services;

class UserAgentService
{
    protected array $agents;
    protected bool $rotationEnabled;

    public function __construct(array $agents = [], bool $rotationEnabled = true)
    {
        $this->agents = $agents;
        $this->rotationEnabled = $rotationEnabled;
    }

    /**
     * Get a user agent (random if rotation enabled).
     */
    public function get(): string
    {
        if (!$this->rotationEnabled || empty($this->agents)) {
            return $this->getDefault();
        }

        return $this->agents[array_rand($this->agents)];
    }

    /**
     * Get default user agent.
     */
    protected function getDefault(): string
    {
        return 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/120.0.0.0 Safari/537.36';
    }
}

