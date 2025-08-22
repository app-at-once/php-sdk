<?php

namespace AppAtOnce\Modules;

/**
 * Email module for sending emails
 */
class EmailModule extends BaseModule
{
    protected function getBaseEndpoint(): string
    {
        return '/email';
    }

    public function send(array $emailData): array
    {
        return $this->post('/send', $emailData);
    }

    public function sendTemplate(string $templateId, array $data): array
    {
        return $this->post('/send-template', [
            'template_id' => $templateId,
            'data' => $data,
        ]);
    }

    public function getTemplates(): array
    {
        return $this->get('/templates');
    }
}