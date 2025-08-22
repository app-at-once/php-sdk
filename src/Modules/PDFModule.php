<?php

namespace AppAtOnce\Modules;

class PDFModule extends BaseModule
{
    protected function getBaseEndpoint(): string
    {
        return '/pdf';
    }

    public function generate(array $data): array
    {
        return $this->post('/generate', $data);
    }

    public function merge(array $pdfIds): array
    {
        return $this->post('/merge', ['pdf_ids' => $pdfIds]);
    }
}
