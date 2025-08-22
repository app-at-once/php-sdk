<?php

namespace AppAtOnce\Exceptions;

/**
 * Exception thrown when network operations fail
 */
class NetworkException extends AppAtOnceException
{
    public function __construct(string $message = '', int $code = 0, ?\Exception $previous = null)
    {
        parent::__construct($message, $code, $previous);
    }
}