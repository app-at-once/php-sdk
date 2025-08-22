<?php

namespace AppAtOnce\Exceptions;

/**
 * Exception thrown when validation fails
 */
class ValidationException extends AppAtOnceException
{
    protected array $errors = [];

    public function __construct(string $message = '', int $code = 400, ?AppAtOnceException $previous = null, array $errors = [])
    {
        parent::__construct($message, $code, $previous);
        $this->errors = $errors;
    }

    /**
     * Get validation errors
     */
    public function getErrors(): array
    {
        return $this->errors;
    }

    /**
     * Set validation errors
     */
    public function setErrors(array $errors): void
    {
        $this->errors = $errors;
    }

    /**
     * Add validation error
     */
    public function addError(string $field, string $message): void
    {
        if (!isset($this->errors[$field])) {
            $this->errors[$field] = [];
        }
        $this->errors[$field][] = $message;
    }

    /**
     * Check if there are validation errors
     */
    public function hasErrors(): bool
    {
        return !empty($this->errors);
    }

    /**
     * Get first error message
     */
    public function getFirstError(): ?string
    {
        if (empty($this->errors)) {
            return null;
        }

        $firstField = array_key_first($this->errors);
        $firstFieldErrors = $this->errors[$firstField];
        
        return is_array($firstFieldErrors) ? $firstFieldErrors[0] : $firstFieldErrors;
    }

    /**
     * Convert exception to array
     */
    public function toArray(): array
    {
        $array = parent::toArray();
        $array['errors'] = $this->errors;
        return $array;
    }
}