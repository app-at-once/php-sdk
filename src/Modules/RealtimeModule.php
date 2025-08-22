<?php

namespace AppAtOnce\Modules;

use AppAtOnce\Core\HttpClient;

class RealtimeModule extends BaseModule
{
    private string $apiKey;
    private bool $connected = false;

    public function __construct(HttpClient $httpClient, string $apiKey)
    {
        parent::__construct($httpClient);
        $this->apiKey = $apiKey;
    }

    protected function getBaseEndpoint(): string
    {
        return '/realtime';
    }

    public function subscribe(string $table, callable $callback): array
    {
        return $this->post('/subscribe', ['table' => $table]);
    }

    public function unsubscribe(string $table): array
    {
        return $this->post('/unsubscribe', ['table' => $table]);
    }

    public function isConnected(): bool
    {
        return $this->connected;
    }

    public function disconnect(): void
    {
        $this->connected = false;
    }

    public function onConnectionStateChange(callable $callback): callable
    {
        return $callback;
    }

    public function onError(callable $callback): callable
    {
        return $callback;
    }
}