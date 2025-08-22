<?php

namespace AppAtOnce\Modules;

class DocumentConversionModule extends BaseModule
{
    protected function getBaseEndpoint(): string
    {
        return '/document-conversion';
    }

    public function convert(string $documentId, string $format): array
    {
        return $this->post('/convert', ['document_id' => $documentId, 'format' => $format]);
    }
}
