<?php

namespace AppAtOnce\Modules;

class N8nWorkflowModule extends BaseModule
{
    protected function getBaseEndpoint(): string
    {
        return '/n8n-workflow';
    }

    public function execute(string $workflowId, array $data = []): array
    {
        return $this->post('/execute', ['workflow_id' => $workflowId, 'data' => $data]);
    }
}