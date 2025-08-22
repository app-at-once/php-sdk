<?php

namespace AppAtOnce\Core;

use AppAtOnce\Constants;
use AppAtOnce\Exceptions\AppAtOnceException;
use AppAtOnce\Exceptions\NetworkException;
use AppAtOnce\Exceptions\TimeoutException;
use AppAtOnce\Exceptions\ValidationException;
use AppAtOnce\Types\ApiResponse;
use GuzzleHttp\Client;
use GuzzleHttp\Exception\ClientException;
use GuzzleHttp\Exception\ConnectException;
use GuzzleHttp\Exception\RequestException;
use GuzzleHttp\Exception\ServerException;
use GuzzleHttp\Exception\TooManyRedirectsException;
use GuzzleHttp\Psr7\Request;
use GuzzleHttp\RequestOptions;
use Psr\Http\Message\ResponseInterface;
use Psr\Http\Message\StreamInterface;

/**
 * HTTP Client for AppAtOnce API communication
 */
class HttpClient
{
    private Client $client;
    private string $apiKey;
    private array $headers;
    private bool $debug;
    private int $timeout;
    private int $connectTimeout;
    private int $maxRetries;
    private int $retryDelay;

    public function __construct(
        string $apiKey,
        ?int $timeout = null,
        ?string $baseUrl = null
    ) {
        $this->apiKey = $apiKey;
        $this->timeout = $timeout ?? Constants::getTimeout();
        $this->connectTimeout = Constants::DEFAULT_CONNECT_TIMEOUT;
        $this->maxRetries = Constants::MAX_RETRIES;
        $this->retryDelay = Constants::RETRY_DELAY;
        $this->debug = Constants::isDebugEnabled();

        $this->headers = [
            Constants::HEADER_API_KEY => $this->apiKey,
            Constants::HEADER_CONTENT_TYPE => Constants::CONTENT_TYPE_JSON,
            Constants::HEADER_USER_AGENT => Constants::getUserAgent(),
        ];

        $this->client = new Client([
            'base_uri' => $baseUrl ?? Constants::getBaseUrl(),
            'timeout' => $this->timeout,
            'connect_timeout' => $this->connectTimeout,
            'headers' => $this->headers,
            'http_errors' => false, // We'll handle errors manually
        ]);
    }

    /**
     * Perform GET request
     */
    public function get(string $uri, array $query = []): ApiResponse
    {
        $options = [];
        if (!empty($query)) {
            $options[RequestOptions::QUERY] = $query;
        }

        return $this->request('GET', $uri, $options);
    }

    /**
     * Perform POST request
     */
    public function post(string $uri, array $data = [], array $options = []): ApiResponse
    {
        if (!empty($data)) {
            $options[RequestOptions::JSON] = $data;
        }

        return $this->request('POST', $uri, $options);
    }

    /**
     * Perform PUT request
     */
    public function put(string $uri, array $data = [], array $options = []): ApiResponse
    {
        if (!empty($data)) {
            $options[RequestOptions::JSON] = $data;
        }

        return $this->request('PUT', $uri, $options);
    }

    /**
     * Perform PATCH request
     */
    public function patch(string $uri, array $data = [], array $options = []): ApiResponse
    {
        if (!empty($data)) {
            $options[RequestOptions::JSON] = $data;
        }

        return $this->request('PATCH', $uri, $options);
    }

    /**
     * Perform DELETE request
     */
    public function delete(string $uri, array $options = []): ApiResponse
    {
        return $this->request('DELETE', $uri, $options);
    }

    /**
     * Upload file with multipart form data
     */
    public function uploadFile(string $uri, array $data, string $fileField, string $filePath): ApiResponse
    {
        if (!file_exists($filePath)) {
            throw new ValidationException("File not found: {$filePath}");
        }

        $fileSize = filesize($filePath);
        if ($fileSize > Constants::MAX_FILE_SIZE) {
            throw new ValidationException("File size exceeds maximum allowed size");
        }

        $multipart = [];
        
        // Add regular form fields
        foreach ($data as $key => $value) {
            $multipart[] = [
                'name' => $key,
                'contents' => $value,
            ];
        }

        // Add file field
        $multipart[] = [
            'name' => $fileField,
            'contents' => fopen($filePath, 'r'),
            'filename' => basename($filePath),
        ];

        $options = [
            RequestOptions::MULTIPART => $multipart,
        ];

        // Remove Content-Type header for multipart requests
        $customHeaders = $this->headers;
        unset($customHeaders[Constants::HEADER_CONTENT_TYPE]);
        $options[RequestOptions::HEADERS] = $customHeaders;

        return $this->request('POST', $uri, $options);
    }

    /**
     * Set custom header
     */
    public function setHeader(string $name, string $value): void
    {
        $this->headers[$name] = $value;
    }

    /**
     * Remove header
     */
    public function removeHeader(string $name): void
    {
        unset($this->headers[$name]);
    }

    /**
     * Update API key
     */
    public function updateApiKey(string $apiKey): void
    {
        $this->apiKey = $apiKey;
        $this->headers[Constants::HEADER_API_KEY] = $apiKey;
    }

    /**
     * Set transaction ID for database transactions
     */
    public function setTransactionId(string $transactionId): void
    {
        $this->setHeader(Constants::HEADER_TRANSACTION_ID, $transactionId);
    }

    /**
     * Remove transaction ID
     */
    public function clearTransactionId(): void
    {
        $this->removeHeader(Constants::HEADER_TRANSACTION_ID);
    }

    /**
     * Main request method with retry logic
     */
    private function request(string $method, string $uri, array $options = []): ApiResponse
    {
        $attempts = 0;
        $lastException = null;

        while ($attempts < $this->maxRetries) {
            try {
                $attempts++;
                
                if ($this->debug) {
                    $this->logRequest($method, $uri, $options);
                }

                // Merge headers if not already set in options
                if (!isset($options[RequestOptions::HEADERS])) {
                    $options[RequestOptions::HEADERS] = $this->headers;
                }

                $response = $this->client->request($method, $uri, $options);
                
                if ($this->debug) {
                    $this->logResponse($response);
                }

                return $this->parseResponse($response);

            } catch (ConnectException $e) {
                $lastException = new NetworkException(
                    "Connection failed: {$e->getMessage()}",
                    0,
                    $e
                );
            } catch (TooManyRedirectsException $e) {
                $lastException = new NetworkException(
                    "Too many redirects: {$e->getMessage()}",
                    0,
                    $e
                );
            } catch (RequestException $e) {
                if ($e->hasResponse()) {
                    $response = $e->getResponse();
                    return $this->parseResponse($response);
                }
                
                if (strpos($e->getMessage(), 'timeout') !== false) {
                    $lastException = new TimeoutException(
                        "Request timeout: {$e->getMessage()}",
                        0,
                        $e
                    );
                } else {
                    $lastException = new NetworkException(
                        "Network error: {$e->getMessage()}",
                        0,
                        $e
                    );
                }
            }

            // Don't retry on certain types of errors
            if ($lastException instanceof TimeoutException && $attempts < $this->maxRetries) {
                usleep($this->retryDelay * 1000); // Convert to microseconds
                continue;
            }

            break;
        }

        throw $lastException ?? new AppAtOnceException('Unknown error occurred');
    }

    /**
     * Parse HTTP response into ApiResponse
     */
    private function parseResponse(ResponseInterface $response): ApiResponse
    {
        $statusCode = $response->getStatusCode();
        $body = $response->getBody()->getContents();
        
        // Try to decode JSON response
        $data = null;
        if (!empty($body)) {
            $decoded = json_decode($body, true);
            if (json_last_error() === JSON_ERROR_NONE) {
                $data = $decoded;
            } else {
                $data = ['message' => $body];
            }
        }

        $apiResponse = new ApiResponse($statusCode, $data);

        // Handle error responses
        if ($statusCode >= 400) {
            $this->handleErrorResponse($apiResponse);
        }

        return $apiResponse;
    }

    /**
     * Handle error responses and throw appropriate exceptions
     */
    private function handleErrorResponse(ApiResponse $response): void
    {
        $statusCode = $response->getStatusCode();
        $data = $response->getData();
        $message = $data['message'] ?? $data['error'] ?? 'Unknown error';

        switch ($statusCode) {
            case 400:
                throw new ValidationException($message, $statusCode);
            case 401:
                throw new AppAtOnceException('Invalid API key or authentication failed', $statusCode);
            case 403:
                throw new AppAtOnceException('Permission denied', $statusCode);
            case 404:
                throw new AppAtOnceException('Resource not found', $statusCode);
            case 409:
                throw new AppAtOnceException('Conflict: ' . $message, $statusCode);
            case 422:
                throw new ValidationException($message, $statusCode);
            case 429:
                throw new AppAtOnceException('Rate limit exceeded', $statusCode);
            case 500:
            case 502:
            case 503:
            case 504:
                throw new AppAtOnceException('Server error: ' . $message, $statusCode);
            default:
                throw new AppAtOnceException($message, $statusCode);
        }
    }

    /**
     * Log request for debugging
     */
    private function logRequest(string $method, string $uri, array $options): void
    {
        echo "[AppAtOnce SDK] {$method} {$uri}\n";
        
        if (isset($options[RequestOptions::JSON])) {
            echo "[AppAtOnce SDK Request Body]: " . json_encode($options[RequestOptions::JSON], JSON_PRETTY_PRINT) . "\n";
        }
        
        if (isset($options[RequestOptions::QUERY])) {
            echo "[AppAtOnce SDK Query]: " . http_build_query($options[RequestOptions::QUERY]) . "\n";
        }
    }

    /**
     * Log response for debugging
     */
    private function logResponse(ResponseInterface $response): void
    {
        echo "[AppAtOnce SDK Response] Status: {$response->getStatusCode()}\n";
        
        $body = $response->getBody()->getContents();
        if (!empty($body)) {
            // Reset stream position for subsequent reads
            $response->getBody()->rewind();
            
            $decoded = json_decode($body, true);
            if (json_last_error() === JSON_ERROR_NONE) {
                echo "[AppAtOnce SDK Response Body]: " . json_encode($decoded, JSON_PRETTY_PRINT) . "\n";
            } else {
                echo "[AppAtOnce SDK Response Body]: {$body}\n";
            }
        }
    }

    /**
     * Get the underlying Guzzle client
     */
    public function getClient(): Client
    {
        return $this->client;
    }

    /**
     * Get current API key
     */
    public function getApiKey(): string
    {
        return $this->apiKey;
    }

    /**
     * Get current headers
     */
    public function getHeaders(): array
    {
        return $this->headers;
    }
}