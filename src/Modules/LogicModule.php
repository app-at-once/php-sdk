<?php

namespace AppAtOnce\Modules;

use AppAtOnce\Exceptions\ValidationException;

/**
 * Logic module for business logic and custom functions
 */
class LogicModule extends BaseModule
{
    protected function getBaseEndpoint(): string
    {
        return '/logic';
    }

    /**
     * Create a new logic flow
     */
    public function createLogicFlow(array $logic): array
    {
        if (empty($logic['name'])) {
            throw new ValidationException('Logic flow name is required');
        }

        return $this->post('/flows', $logic);
    }

    /**
     * Update an existing logic flow
     */
    public function updateLogicFlow(string $logicId, array $updates): array
    {
        if (empty($logicId)) {
            throw new ValidationException('Logic ID is required');
        }

        return $this->patch("/flows/{$logicId}", $updates);
    }

    /**
     * Get a logic flow by ID
     */
    public function getLogicFlow(string $logicId): array
    {
        if (empty($logicId)) {
            throw new ValidationException('Logic ID is required');
        }

        return $this->get("/flows/{$logicId}");
    }

    /**
     * List all logic flows
     */
    public function listLogicFlows(array $options = []): array
    {
        return $this->get('/flows', $options);
    }

    /**
     * Delete a logic flow
     */
    public function deleteLogicFlow(string $logicId): array
    {
        if (empty($logicId)) {
            throw new ValidationException('Logic ID is required');
        }

        return $this->delete("/flows/{$logicId}");
    }

    /**
     * Clone a logic flow
     */
    public function cloneLogicFlow(string $logicId, string $name): array
    {
        if (empty($logicId) || empty($name)) {
            throw new ValidationException('Logic ID and name are required');
        }

        return $this->post("/flows/{$logicId}/clone", ['name' => $name]);
    }

    /**
     * Execute a logic flow by ID
     */
    public function executeLogic(string $logicId, array $input = [], array $options = []): array
    {
        if (empty($logicId)) {
            throw new ValidationException('Logic ID is required');
        }

        return $this->post("/flows/{$logicId}/execute", array_merge($options, ['input' => $input]));
    }

    /**
     * Execute a logic flow by name
     */
    public function executeLogicByName(string $name, array $input = [], array $options = []): array
    {
        if (empty($name)) {
            throw new ValidationException('Logic name is required');
        }

        return $this->post('/execute', array_merge($options, [
            'name' => $name,
            'input' => $input
        ]));
    }

    /**
     * Execute logic asynchronously
     */
    public function executeLogicAsync(string $name, array $input = [], array $options = []): array
    {
        return $this->executeLogicByName($name, $input, array_merge($options, ['async' => true]));
    }

    /**
     * Get execution details
     */
    public function getExecution(string $executionId): array
    {
        if (empty($executionId)) {
            throw new ValidationException('Execution ID is required');
        }

        return $this->get("/executions/{$executionId}");
    }

    /**
     * List executions
     */
    public function listExecutions(string $logicId = null, array $options = []): array
    {
        if ($logicId) {
            $options['logicId'] = $logicId;
        }

        return $this->get('/executions', $options);
    }

    /**
     * Cancel an execution
     */
    public function cancelExecution(string $executionId): array
    {
        if (empty($executionId)) {
            throw new ValidationException('Execution ID is required');
        }

        return $this->post("/executions/{$executionId}/cancel");
    }

    /**
     * Get execution status
     */
    public function getExecutionStatus(string $executionId): array
    {
        if (empty($executionId)) {
            throw new ValidationException('Execution ID is required');
        }

        return $this->get("/executions/{$executionId}/status");
    }

    /**
     * Get execution logs
     */
    public function getExecutionLogs(string $executionId, array $options = []): array
    {
        if (empty($executionId)) {
            throw new ValidationException('Execution ID is required');
        }

        return $this->get("/executions/{$executionId}/logs", $options);
    }

    /**
     * Get logic versions
     */
    public function getLogicVersions(string $logicId): array
    {
        if (empty($logicId)) {
            throw new ValidationException('Logic ID is required');
        }

        return $this->get("/flows/{$logicId}/versions");
    }

    /**
     * Activate a logic version
     */
    public function activateLogicVersion(string $logicId, int $version): array
    {
        if (empty($logicId)) {
            throw new ValidationException('Logic ID is required');
        }

        return $this->post("/flows/{$logicId}/versions/{$version}/activate");
    }

    /**
     * Rollback to a previous version
     */
    public function rollbackLogic(string $logicId, int $version): array
    {
        if (empty($logicId)) {
            throw new ValidationException('Logic ID is required');
        }

        return $this->post("/flows/{$logicId}/rollback", ['version' => $version]);
    }

    /**
     * Validate logic flow
     */
    public function validateLogic(array $logic): array
    {
        return $this->post('/validate', $logic);
    }

    /**
     * Test logic flow
     */
    public function testLogic(string $logicId, array $input = [], array $options = []): array
    {
        if (empty($logicId)) {
            throw new ValidationException('Logic ID is required');
        }

        return $this->post("/flows/{$logicId}/test", array_merge($options, ['input' => $input]));
    }

    /**
     * Get logic statistics
     */
    public function getLogicStats(string $logicId, array $options = []): array
    {
        if (empty($logicId)) {
            throw new ValidationException('Logic ID is required');
        }

        return $this->get("/flows/{$logicId}/stats", $options);
    }

    /**
     * Create a template from logic
     */
    public function createTemplate(string $logicId, array $template): array
    {
        if (empty($logicId)) {
            throw new ValidationException('Logic ID is required');
        }

        if (empty($template['name'])) {
            throw new ValidationException('Template name is required');
        }

        return $this->post("/flows/{$logicId}/template", $template);
    }

    /**
     * List available templates
     */
    public function listTemplates(array $options = []): array
    {
        return $this->get('/templates', $options);
    }

    /**
     * Create logic from template
     */
    public function createFromTemplate(string $templateId, string $name): array
    {
        if (empty($templateId) || empty($name)) {
            throw new ValidationException('Template ID and name are required');
        }

        return $this->post("/templates/{$templateId}/create", ['name' => $name]);
    }

    /**
     * Create webhook for logic
     */
    public function createLogicWebhook(string $logicId, array $webhook): array
    {
        if (empty($logicId)) {
            throw new ValidationException('Logic ID is required');
        }

        if (empty($webhook['url'])) {
            throw new ValidationException('Webhook URL is required');
        }

        return $this->post("/flows/{$logicId}/webhooks", $webhook);
    }

    /**
     * List logic webhooks
     */
    public function listLogicWebhooks(string $logicId): array
    {
        if (empty($logicId)) {
            throw new ValidationException('Logic ID is required');
        }

        return $this->get("/flows/{$logicId}/webhooks");
    }

    /**
     * Delete logic webhook
     */
    public function deleteLogicWebhook(string $logicId, string $webhookId): array
    {
        if (empty($logicId) || empty($webhookId)) {
            throw new ValidationException('Logic ID and webhook ID are required');
        }

        return $this->delete("/flows/{$logicId}/webhooks/{$webhookId}");
    }

    /**
     * Publish logic flow
     */
    public function publishLogic(string $logicId, array $options = []): array
    {
        if (empty($logicId)) {
            throw new ValidationException('Logic ID is required');
        }

        return $this->post("/flows/{$logicId}/publish", $options);
    }

    /**
     * List all logic (alias for listLogicFlows)
     */
    public function listLogic(): array
    {
        return $this->listLogicFlows();
    }

    /**
     * Get logic by name
     */
    public function getLogic(string $name): array
    {
        if (empty($name)) {
            throw new ValidationException('Logic name is required');
        }

        return $this->get("/logic/{$name}");
    }

    /**
     * Execute a logic function (legacy method)
     */
    public function execute(string $functionName, array $params = []): array
    {
        return $this->executeLogicByName($functionName, $params);
    }

    /**
     * List available logic functions (legacy method)
     */
    public function listFunctions(): array
    {
        return $this->listLogicFlows();
    }

    /**
     * Get function details (legacy method)
     */
    public function getFunction(string $functionName): array
    {
        return $this->getLogic($functionName);
    }
}