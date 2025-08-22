<?php

namespace AppAtOnce\Modules;

class VideoModule extends BaseModule
{
    protected function getBaseEndpoint(): string
    {
        return '/video';
    }

    public function process(string $videoId, array $operations): array
    {
        return $this->post('/process', ['video_id' => $videoId, 'operations' => $operations]);
    }

    public function generateThumbnail(string $videoId, array $options = []): array
    {
        return $this->post('/thumbnail', ['video_id' => $videoId, 'options' => $options]);
    }
}
