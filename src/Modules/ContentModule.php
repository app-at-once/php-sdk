<?php

namespace AppAtOnce\Modules;

class ContentModule extends BaseModule
{
    protected function getBaseEndpoint(): string
    {
        return '/content';
    }

    public function create(array $contentData): array
    {
        return $this->post('/', $contentData);
    }

    public function list(array $filters = []): array
    {
        return $this->get('/', $filters);
    }

    public function getContent(string $contentId): array
    {
        return $this->get("/{$contentId}");
    }

    public function update(string $contentId, array $data): array
    {
        return $this->patch("/{$contentId}", $data);
    }

    public function deleteContent(string $contentId): array
    {
        return parent::delete("/{$contentId}");
    }
}
