<?php

namespace Shammaa\LaravelSmartScraper\Services;

use Shammaa\LaravelSmartScraper\Exceptions\ValidationException;

class SchemaValidatorService
{
    protected bool $strictMode;

    public function __construct(bool $strictMode = false)
    {
        $this->strictMode = $strictMode;
    }

    /**
     * Validate data against schema.
     */
    public function validate(array $data, array $schema): bool
    {
        foreach ($schema as $key => $rules) {
            $required = $rules['required'] ?? false;
            $type = $rules['type'] ?? null;
            $default = $rules['default'] ?? null;

            // Check if required field exists
            if ($required && !isset($data[$key])) {
                if ($this->strictMode) {
                    throw new ValidationException("Required field '{$key}' is missing");
                }
                return false;
            }

            // Set default value if missing
            if (!isset($data[$key]) && $default !== null) {
                $data[$key] = $default;
            }

            // Validate type
            if (isset($data[$key]) && $type) {
                if (!$this->validateType($data[$key], $type)) {
                    if ($this->strictMode) {
                        throw new ValidationException("Field '{$key}' must be of type '{$type}'");
                    }
                    return false;
                }
            }
        }

        return true;
    }

    /**
     * Validate type.
     */
    protected function validateType($value, string $type): bool
    {
        return match ($type) {
            'string' => is_string($value),
            'integer', 'int' => is_int($value),
            'float', 'double' => is_float($value),
            'boolean', 'bool' => is_bool($value),
            'array' => is_array($value),
            'object' => is_object($value),
            default => true,
        };
    }
}

