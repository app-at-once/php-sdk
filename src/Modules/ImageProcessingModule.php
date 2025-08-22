<?php

namespace AppAtOnce\Modules;

class ImageProcessingModule extends BaseModule
{
    protected function getBaseEndpoint(): string
    {
        return '/image-processing';
    }

    public function resize(string $imageId, array $dimensions): array
    {
        return $this->post('/resize', ['image_id' => $imageId, 'dimensions' => $dimensions]);
    }

    public function crop(string $imageId, array $cropData): array
    {
        return $this->post('/crop', ['image_id' => $imageId, 'crop_data' => $cropData]);
    }
}
