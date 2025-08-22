<?php

namespace AppAtOnce\Modules;

class PushModule extends BaseModule
{
    protected function getBaseEndpoint(): string
    {
        return '/push';
    }

    public function send(array $pushData): array
    {
        return $this->post('/send', $pushData);
    }
}