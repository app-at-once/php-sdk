<?php

namespace AppAtOnce\Modules;

class WorkflowModule extends BaseModule
{
    protected function getBaseEndpoint(): string
    {
        return '/workflow';
    }

    public function execute(string $workflowId, array $data = []): array
    {
        return $this->post('/execute', ['workflow_id' => $workflowId, 'data' => $data]);
    }

    public function list(): array
    {
        return $this->get('/list');
    }
}