<?php

namespace AppAtOnce\Exceptions;

use Exception;

/**
 * Base exception class for AppAtOnce SDK
 */
class AppAtOnceException extends Exception
{
    protected array $context = [];

    public function __construct(string $message = '', int $code = 0, ?Exception $previous = null, array $context = [])
    {
        parent::__construct($message, $code, $previous);
        $this->context = $context;
    }

    /**
     * Get additional context data
     */
    public function getContext(): array
    {
        return $this->context;
    }

    /**
     * Set additional context data
     */
    public function setContext(array $context): void
    {
        $this->context = $context;
    }

    /**
     * Add context data
     */
    public function addContext(string $key, $value): void
    {
        $this->context[$key] = $value;
    }

    /**
     * Convert exception to array
     */
    public function toArray(): array
    {
        return [
            'message' => $this->getMessage(),
            'code' => $this->getCode(),
            'file' => $this->getFile(),
            'line' => $this->getLine(),
            'context' => $this->context,
            'trace' => $this->getTrace(),
        ];
    }

    /**
     * Convert exception to JSON
     */
    public function toJson(): string
    {
        return json_encode($this->toArray(), JSON_PRETTY_PRINT);
    }

    /**
     * Get errors (alias for getContext for backward compatibility)
     */
    public function getErrors(): array
    {
        return $this->context;
    }
}