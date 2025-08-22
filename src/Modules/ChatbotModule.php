<?php

namespace AppAtOnce\Modules;

use AppAtOnce\Core\HttpClient;

class ChatbotModule extends BaseModule
{
    private RealtimeModule $realtime;
    private string $apiKey;

    public function __construct(HttpClient $httpClient, RealtimeModule $realtime, string $apiKey)
    {
        parent::__construct($httpClient);
        $this->realtime = $realtime;
        $this->apiKey = $apiKey;
    }

    protected function getBaseEndpoint(): string
    {
        return '/chatbot';
    }

    public function sendMessage(string $chatId, string $message): array
    {
        return $this->post('/message', ['chat_id' => $chatId, 'message' => $message]);
    }

    public function createChat(array $config): array
    {
        return $this->post('/chat', $config);
    }
}
