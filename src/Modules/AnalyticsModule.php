<?php

namespace AppAtOnce\Modules;

class AnalyticsModule extends BaseModule
{
    protected function getBaseEndpoint(): string
    {
        return '/analytics';
    }

    public function track(string $event, array $properties = []): array
    {
        return $this->post('/track', ['event' => $event, 'properties' => $properties]);
    }

    public function getMetrics(array $query): array
    {
        return $this->get('/metrics', $query);
    }

    public function createReport(array $config): array
    {
        return $this->post('/report', $config);
    }
}
