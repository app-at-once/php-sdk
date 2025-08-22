<?php

namespace AppAtOnce\Modules;

class TriggersModule extends BaseModule
{
    protected function getBaseEndpoint(): string
    {
        return '/triggers';
    }

    public function create(array $triggerData): array
    {
        return $this->post('/', $triggerData);
    }

    public function list(): array
    {
        return $this->get('/');
    }

    public function delete(string $triggerId): array
    {
        return $this->delete("/{$triggerId}");
    }
}