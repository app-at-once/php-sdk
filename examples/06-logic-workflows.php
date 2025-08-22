<?php
/**
 * AppAtOnce PHP SDK - Logic and Workflow Examples
 */

require_once __DIR__ . '/../vendor/autoload.php';

use AppAtOnce\AppAtOnceClient;

$client = AppAtOnceClient::create('your-api-key-here');

try {
    // Create a logic flow
    $logicFlow = $client->logic->createLogicFlow([
        'name' => 'process-order',
        'description' => 'Process new order workflow',
        'trigger' => [
            'type' => 'webhook',
            'config' => ['path' => '/webhooks/new-order']
        ],
        'steps' => [
            [
                'id' => 'validate',
                'type' => 'condition',
                'config' => [
                    'condition' => 'input.amount > 0 && input.customer_id',
                    'true_path' => 'check-inventory',
                    'false_path' => 'reject-order'
                ]
            ],
            [
                'id' => 'check-inventory',
                'type' => 'http',
                'config' => [
                    'method' => 'GET',
                    'url' => 'https://api.example.com/inventory',
                    'params' => ['sku' => '{{input.product_sku}}']
                ]
            ],
            [
                'id' => 'process-payment',
                'type' => 'function',
                'config' => [
                    'function' => 'processPayment',
                    'params' => [
                        'amount' => '{{input.amount}}',
                        'customer_id' => '{{input.customer_id}}'
                    ]
                ]
            ],
            [
                'id' => 'send-confirmation',
                'type' => 'email',
                'config' => [
                    'to' => '{{input.customer_email}}',
                    'subject' => 'Order Confirmation #{{input.order_id}}',
                    'template' => 'order-confirmation'
                ]
            ]
        ]
    ]);
    echo "Logic flow created: {$logicFlow['id']}\n";

    // Execute logic flow
    $execution = $client->logic->executeLogic($logicFlow['id'], [
        'order_id' => '12345',
        'customer_id' => 'cust_789',
        'customer_email' => 'customer@example.com',
        'product_sku' => 'PROD-001',
        'amount' => 99.99
    ]);
    echo "Execution started: {$execution['execution_id']}\n";

    // Execute logic by name (simpler)
    $result = $client->logic->executeLogicByName('process-order', [
        'order_id' => '12346',
        'customer_id' => 'cust_790',
        'customer_email' => 'another@example.com',
        'product_sku' => 'PROD-002',
        'amount' => 149.99
    ]);
    echo "Logic executed, result: " . json_encode($result['output']) . "\n";

    // Execute logic asynchronously for long-running tasks
    $asyncExecution = $client->logic->executeLogicAsync('data-processing', [
        'dataset_id' => 'dataset_123',
        'operation' => 'transform',
        'params' => ['normalize' => true, 'aggregate' => 'daily']
    ]);
    echo "Async execution started: {$asyncExecution['execution_id']}\n";

    // Check execution status
    $status = $client->logic->getExecutionStatus($asyncExecution['execution_id']);
    echo "Execution status: {$status['status']}\n"; // pending, running, completed, failed

    // Get execution details
    $executionDetails = $client->logic->getExecution($asyncExecution['execution_id']);
    echo "Execution progress: {$executionDetails['progress']}%\n";
    if ($executionDetails['status'] === 'completed') {
        echo "Result: " . json_encode($executionDetails['output']) . "\n";
    }

    // Get execution logs
    $logs = $client->logic->getExecutionLogs($asyncExecution['execution_id'], [
        'level' => 'info', // info, warning, error
        'limit' => 100
    ]);
    foreach ($logs['logs'] as $log) {
        echo "[{$log['timestamp']}] {$log['level']}: {$log['message']}\n";
    }

    // List all logic flows
    $flows = $client->logic->listLogicFlows([
        'status' => 'active',
        'category' => 'order-processing'
    ]);
    echo "Active flows: " . count($flows['flows']) . "\n";

    // Update logic flow
    $updated = $client->logic->updateLogicFlow($logicFlow['id'], [
        'description' => 'Updated order processing workflow',
        'config' => [
            'timeout' => 30000, // 30 seconds
            'retry' => 3
        ]
    ]);
    echo "Logic flow updated\n";

    // Clone logic flow for testing
    $cloned = $client->logic->cloneLogicFlow($logicFlow['id'], 'process-order-test');
    echo "Logic flow cloned: {$cloned['id']}\n";

    // Test logic flow without executing
    $testResult = $client->logic->testLogic($logicFlow['id'], [
        'order_id' => 'TEST-001',
        'customer_id' => 'test_cust',
        'customer_email' => 'test@example.com',
        'product_sku' => 'TEST-SKU',
        'amount' => 1.00
    ]);
    echo "Test result: {$testResult['status']}\n";
    if ($testResult['errors']) {
        foreach ($testResult['errors'] as $error) {
            echo "- Error at step {$error['step']}: {$error['message']}\n";
        }
    }

    // Validate logic flow configuration
    $validation = $client->logic->validateLogic([
        'name' => 'new-logic',
        'steps' => [/* ... */]
    ]);
    echo "Validation: " . ($validation['valid'] ? 'Passed' : 'Failed') . "\n";

    // Version management
    $versions = $client->logic->getLogicVersions($logicFlow['id']);
    echo "Logic flow has " . count($versions) . " versions\n";

    // Activate specific version
    $client->logic->activateLogicVersion($logicFlow['id'], 2);
    echo "Activated version 2\n";

    // Rollback to previous version
    $client->logic->rollbackLogic($logicFlow['id'], 1);
    echo "Rolled back to version 1\n";

    // Create template from logic
    $template = $client->logic->createTemplate($logicFlow['id'], [
        'name' => 'Order Processing Template',
        'description' => 'Reusable template for order processing',
        'category' => 'e-commerce',
        'variables' => [
            'notification_email',
            'inventory_api_url'
        ]
    ]);
    echo "Template created: {$template['id']}\n";

    // List available templates
    $templates = $client->logic->listTemplates([
        'category' => 'e-commerce'
    ]);
    echo "Available templates: " . count($templates['templates']) . "\n";

    // Create logic from template
    $fromTemplate = $client->logic->createFromTemplate($template['id'], 'new-order-processor');
    echo "Logic created from template: {$fromTemplate['id']}\n";

    // Webhook management
    $webhook = $client->logic->createLogicWebhook($logicFlow['id'], [
        'url' => 'https://yourapp.com/webhooks/logic-complete',
        'events' => ['execution.completed', 'execution.failed'],
        'headers' => ['X-Secret' => 'webhook-secret']
    ]);
    echo "Webhook created: {$webhook['id']}\n";

    // List webhooks
    $webhooks = $client->logic->listLogicWebhooks($logicFlow['id']);
    echo "Webhooks configured: " . count($webhooks) . "\n";

    // Get logic statistics
    $stats = $client->logic->getLogicStats($logicFlow['id'], [
        'period' => '7d',
        'metrics' => ['executions', 'success_rate', 'avg_duration']
    ]);
    echo "Statistics for last 7 days:\n";
    echo "- Executions: {$stats['executions']}\n";
    echo "- Success rate: {$stats['success_rate']}%\n";
    echo "- Avg duration: {$stats['avg_duration']}ms\n";

    // List executions
    $executions = $client->logic->listExecutions($logicFlow['id'], [
        'status' => 'completed',
        'limit' => 10
    ]);
    echo "Recent completed executions: " . count($executions['executions']) . "\n";

    // Cancel running execution
    $client->logic->cancelExecution($asyncExecution['execution_id']);
    echo "Execution cancelled\n";

    // Publish logic flow (make it available publicly)
    $published = $client->logic->publishLogic($logicFlow['id'], [
        'visibility' => 'public',
        'tags' => ['order-processing', 'e-commerce'],
        'documentation' => 'https://docs.example.com/logic/process-order'
    ]);
    echo "Logic published: {$published['public_id']}\n";

    // Workflow operations (separate from logic)
    
    // Create a workflow
    $workflow = $client->workflow->create([
        'name' => 'customer-onboarding',
        'steps' => [
            ['type' => 'form', 'config' => ['fields' => ['name', 'email', 'company']]],
            ['type' => 'approval', 'config' => ['approvers' => ['admin@example.com']]],
            ['type' => 'action', 'config' => ['action' => 'create_account']]
        ]
    ]);
    echo "Workflow created: {$workflow['id']}\n";

    // Start workflow instance
    $instance = $client->workflow->start($workflow['id'], [
        'initiator' => 'user@example.com',
        'data' => ['department' => 'sales']
    ]);
    echo "Workflow instance started: {$instance['id']}\n";

    // Get workflow status
    $workflowStatus = $client->workflow->getStatus($instance['id']);
    echo "Workflow status: {$workflowStatus['status']}\n";
    echo "Current step: {$workflowStatus['current_step']}\n";

    // Complete workflow step
    $client->workflow->completeStep($instance['id'], [
        'step_id' => 'step_1',
        'data' => ['approved' => true, 'notes' => 'Looks good']
    ]);
    echo "Workflow step completed\n";

    // N8n workflow integration
    
    // Import N8n workflow
    $n8nWorkflow = $client->n8nWorkflow->import([
        'json' => file_get_contents('n8n-workflow.json'),
        'name' => 'Imported N8n Workflow'
    ]);
    echo "N8n workflow imported: {$n8nWorkflow['id']}\n";

    // Execute N8n workflow
    $n8nResult = $client->n8nWorkflow->execute($n8nWorkflow['id'], [
        'input_data' => ['key' => 'value']
    ]);
    echo "N8n workflow executed\n";

    // Export workflow to N8n format
    $exported = $client->n8nWorkflow->export($workflow['id']);
    file_put_contents('exported-workflow.json', json_encode($exported));
    echo "Workflow exported to N8n format\n";

    // Delete logic flow
    $client->logic->deleteLogicFlow($logicFlow['id']);
    echo "Logic flow deleted\n";

} catch (Exception $e) {
    echo "Error: " . $e->getMessage() . "\n";
}