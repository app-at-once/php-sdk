<?php

namespace AppAtOnce\Modules;

use AppAtOnce\Core\HttpClient;

/**
 * Base class for all AppAtOnce modules
 */
abstract class BaseModule
{
    protected HttpClient $httpClient;

    public function __construct(HttpClient $httpClient)
    {
        $this->httpClient = $httpClient;
    }

    /**
     * Get the HTTP client instance
     */
    protected function getHttpClient(): HttpClient
    {
        return $this->httpClient;
    }

    /**
     * Make a GET request to the module's API endpoint
     */
    protected function get(string $endpoint, array $query = []): array
    {
        $response = $this->httpClient->get($this->getEndpoint($endpoint), $query);
        return $response->getData() ?? [];
    }

    /**
     * Make a POST request to the module's API endpoint
     */
    protected function post(string $endpoint, array $data = []): array
    {
        $response = $this->httpClient->post($this->getEndpoint($endpoint), $data);
        return $response->getData() ?? [];
    }

    /**
     * Make a PUT request to the module's API endpoint
     */
    protected function put(string $endpoint, array $data = []): array
    {
        $response = $this->httpClient->put($this->getEndpoint($endpoint), $data);
        return $response->getData() ?? [];
    }

    /**
     * Make a PATCH request to the module's API endpoint
     */
    protected function patch(string $endpoint, array $data = []): array
    {
        $response = $this->httpClient->patch($this->getEndpoint($endpoint), $data);
        return $response->getData() ?? [];
    }

    /**
     * Make a DELETE request to the module's API endpoint
     */
    protected function delete(string $endpoint): array
    {
        $response = $this->httpClient->delete($this->getEndpoint($endpoint));
        return $response->getData() ?? [];
    }

    /**
     * Get the base endpoint for this module
     */
    abstract protected function getBaseEndpoint(): string;

    /**
     * Build full endpoint path
     */
    protected function getEndpoint(string $path): string
    {
        $base = rtrim($this->getBaseEndpoint(), '/');
        $path = ltrim($path, '/');
        
        if (empty($path)) {
            return $base;
        }
        
        return $base . '/' . $path;
    }
}