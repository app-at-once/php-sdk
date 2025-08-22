<?php

namespace AppAtOnce\Modules;

class ImageEditorModule extends BaseModule
{
    protected function getBaseEndpoint(): string
    {
        return '/image-editor';
    }

    public function applyFilter(string $imageId, string $filter, array $options = []): array
    {
        return $this->post('/filter', [
            'image_id' => $imageId,
            'filter' => $filter,
            'options' => $options
        ]);
    }

    public function addText(string $imageId, array $textData): array
    {
        return $this->post('/text', ['image_id' => $imageId, 'text_data' => $textData]);
    }
}
