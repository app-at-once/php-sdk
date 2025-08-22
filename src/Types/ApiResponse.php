<?php

namespace AppAtOnce\Types;

/**
 * Represents an API response from AppAtOnce
 */
class ApiResponse
{
    private int $statusCode;
    private ?array $data;
    private array $headers;
    private ?string $rawBody;

    public function __construct(int $statusCode, ?array $data = null, array $headers = [], ?string $rawBody = null)
    {
        $this->statusCode = $statusCode;
        $this->data = $data;
        $this->headers = $headers;
        $this->rawBody = $rawBody;
    }

    /**
     * Get HTTP status code
     */
    public function getStatusCode(): int
    {
        return $this->statusCode;
    }

    /**
     * Get response data
     */
    public function getData(): ?array
    {
        return $this->data;
    }

    /**
     * Get response headers
     */
    public function getHeaders(): array
    {
        return $this->headers;
    }

    /**
     * Get raw response body
     */
    public function getRawBody(): ?string
    {
        return $this->rawBody;
    }

    /**
     * Check if response is successful (2xx status code)
     */
    public function isSuccess(): bool
    {
        return $this->statusCode >= 200 && $this->statusCode < 300;
    }

    /**
     * Check if response is an error (4xx or 5xx status code)
     */
    public function isError(): bool
    {
        return $this->statusCode >= 400;
    }

    /**
     * Check if response is a client error (4xx status code)
     */
    public function isClientError(): bool
    {
        return $this->statusCode >= 400 && $this->statusCode < 500;
    }

    /**
     * Check if response is a server error (5xx status code)
     */
    public function isServerError(): bool
    {
        return $this->statusCode >= 500;
    }

    /**
     * Get specific data field
     */
    public function get(string $key, $default = null)
    {
        return $this->data[$key] ?? $default;
    }

    /**
     * Check if data field exists
     */
    public function has(string $key): bool
    {
        return isset($this->data[$key]);
    }

    /**
     * Get error message from response
     */
    public function getErrorMessage(): ?string
    {
        if (!$this->isError() || !$this->data) {
            return null;
        }

        return $this->data['message'] ?? $this->data['error'] ?? 'Unknown error';
    }

    /**
     * Get error code from response
     */
    public function getErrorCode(): ?string
    {
        if (!$this->isError() || !$this->data) {
            return null;
        }

        return $this->data['code'] ?? $this->data['error_code'] ?? null;
    }

    /**
     * Get validation errors from response
     */
    public function getValidationErrors(): array
    {
        if (!$this->isError() || !$this->data) {
            return [];
        }

        return $this->data['errors'] ?? $this->data['validation_errors'] ?? [];
    }

    /**
     * Get pagination info from response
     */
    public function getPagination(): ?array
    {
        if (!$this->data) {
            return null;
        }

        return $this->data['pagination'] ?? $this->data['meta'] ?? null;
    }

    /**
     * Get total count from paginated response
     */
    public function getTotalCount(): ?int
    {
        $pagination = $this->getPagination();
        
        if (!$pagination) {
            return null;
        }

        return $pagination['total'] ?? $pagination['total_count'] ?? null;
    }

    /**
     * Get current page from paginated response
     */
    public function getCurrentPage(): ?int
    {
        $pagination = $this->getPagination();
        
        if (!$pagination) {
            return null;
        }

        return $pagination['page'] ?? $pagination['current_page'] ?? null;
    }

    /**
     * Get page size from paginated response
     */
    public function getPageSize(): ?int
    {
        $pagination = $this->getPagination();
        
        if (!$pagination) {
            return null;
        }

        return $pagination['per_page'] ?? $pagination['page_size'] ?? $pagination['limit'] ?? null;
    }

    /**
     * Check if there are more pages
     */
    public function hasMorePages(): bool
    {
        $pagination = $this->getPagination();
        
        if (!$pagination) {
            return false;
        }

        $currentPage = $this->getCurrentPage();
        $totalPages = $pagination['total_pages'] ?? $pagination['last_page'] ?? null;

        if ($currentPage === null || $totalPages === null) {
            return false;
        }

        return $currentPage < $totalPages;
    }

    /**
     * Convert response to array
     */
    public function toArray(): array
    {
        return [
            'status_code' => $this->statusCode,
            'data' => $this->data,
            'headers' => $this->headers,
            'raw_body' => $this->rawBody,
        ];
    }

    /**
     * Convert response to JSON
     */
    public function toJson(): string
    {
        return json_encode($this->toArray(), JSON_PRETTY_PRINT);
    }

    /**
     * Get string representation
     */
    public function __toString(): string
    {
        return $this->toJson();
    }
}