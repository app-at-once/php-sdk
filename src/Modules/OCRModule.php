<?php

namespace AppAtOnce\Modules;

class OCRModule extends BaseModule
{
    protected function getBaseEndpoint(): string
    {
        return '/ocr';
    }

    public function extractText(string $imageId): array
    {
        return $this->post('/extract', ['image_id' => $imageId]);
    }
}
