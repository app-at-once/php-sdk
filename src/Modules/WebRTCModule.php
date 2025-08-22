<?php

namespace AppAtOnce\Modules;

class WebRTCModule extends BaseModule
{
    protected function getBaseEndpoint(): string
    {
        return '/webrtc';
    }

    public function createRoom(array $config): array
    {
        return $this->post('/room', $config);
    }

    public function joinRoom(string $roomId, array $config = []): array
    {
        return $this->post("/room/{$roomId}/join", $config);
    }

    public function leaveRoom(string $roomId): array
    {
        return $this->post("/room/{$roomId}/leave");
    }
}
