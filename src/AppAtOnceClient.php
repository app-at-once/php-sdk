<?php

namespace AppAtOnce;

use AppAtOnce\Core\HttpClient;
use AppAtOnce\Core\QueryBuilder;
use AppAtOnce\Exceptions\AppAtOnceException;
use AppAtOnce\Exceptions\ValidationException;
use AppAtOnce\Modules\AuthModule;
use AppAtOnce\Modules\LogicModule;
use AppAtOnce\Modules\AIModule;
use AppAtOnce\Modules\StorageModule;
use AppAtOnce\Modules\EmailModule;
use AppAtOnce\Modules\PushModule;
use AppAtOnce\Modules\RealtimeModule;
use AppAtOnce\Modules\WorkflowModule;
use AppAtOnce\Modules\N8nWorkflowModule;
use AppAtOnce\Modules\SchemaModule;
use AppAtOnce\Modules\TriggersModule;
use AppAtOnce\Modules\PaymentModule;
use AppAtOnce\Modules\ImageProcessingModule;
use AppAtOnce\Modules\PDFModule;
use AppAtOnce\Modules\OCRModule;
use AppAtOnce\Modules\DocumentConversionModule;
use AppAtOnce\Modules\ChatbotModule;
use AppAtOnce\Modules\ContentModule;
use AppAtOnce\Modules\ImageEditorModule;
use AppAtOnce\Modules\SpeechModule;
use AppAtOnce\Modules\VideoModule;
use AppAtOnce\Modules\WebRTCModule;
use AppAtOnce\Modules\AnalyticsModule;
use AppAtOnce\Modules\TeamsModule;
use AppAtOnce\Modules\ProjectOAuthModule;
use AppAtOnce\Types\ApiResponse;

/**
 * Main AppAtOnce PHP SDK Client
 */
class AppAtOnceClient
{
    private HttpClient $httpClient;
    private string $apiKey;

    // Module instances - all modules
    public AuthModule $auth;
    public LogicModule $logic;
    public AIModule $ai;
    public StorageModule $storage;
    public EmailModule $email;
    public PushModule $push;
    public RealtimeModule $realtime;
    public WorkflowModule $workflow;
    public N8nWorkflowModule $n8nWorkflow;
    public SchemaModule $schema;
    public TriggersModule $triggers;
    public PaymentModule $payment;
    public ImageProcessingModule $imageProcessing;
    public PDFModule $pdf;
    public OCRModule $ocr;
    public DocumentConversionModule $documentConversion;
    public ChatbotModule $chatbot;
    public ContentModule $content;
    public ImageEditorModule $imageEditor;
    public SpeechModule $speech;
    public VideoModule $video;
    public WebRTCModule $webrtc;
    public AnalyticsModule $analytics;
    public TeamsModule $teams;
    public ProjectOAuthModule $projectOAuth;

    /**
     * Constructor
     */
    public function __construct(string $apiKey, ?int $timeout = null, ?string $baseUrl = null)
    {
        if (empty($apiKey)) {
            throw new ValidationException('API key is required');
        }

        $this->apiKey = $apiKey;
        $this->httpClient = new HttpClient($apiKey, $timeout, $baseUrl);

        // Initialize all modules
        $this->auth = new AuthModule($this->httpClient);
        $this->logic = new LogicModule($this->httpClient);
        $this->ai = new AIModule($this->httpClient);
        $this->storage = new StorageModule($this->httpClient);
        $this->email = new EmailModule($this->httpClient);
        $this->push = new PushModule($this->httpClient);
        $this->realtime = new RealtimeModule($this->httpClient, $this->apiKey);
        $this->workflow = new WorkflowModule($this->httpClient);
        $this->n8nWorkflow = new N8nWorkflowModule($this->httpClient);
        $this->schema = new SchemaModule($this->httpClient, $this->realtime);
        $this->triggers = new TriggersModule($this->httpClient);
        $this->payment = new PaymentModule($this->httpClient);
        $this->imageProcessing = new ImageProcessingModule($this->httpClient);
        $this->pdf = new PDFModule($this->httpClient);
        $this->ocr = new OCRModule($this->httpClient);
        $this->documentConversion = new DocumentConversionModule($this->httpClient);
        $this->chatbot = new ChatbotModule($this->httpClient, $this->realtime, $this->apiKey);
        $this->content = new ContentModule($this->httpClient);
        $this->imageEditor = new ImageEditorModule($this->httpClient);
        $this->speech = new SpeechModule($this->httpClient);
        $this->video = new VideoModule($this->httpClient);
        $this->webrtc = new WebRTCModule($this->httpClient);
        $this->analytics = new AnalyticsModule($this->httpClient);
        $this->teams = new TeamsModule($this->httpClient);
        $this->projectOAuth = new ProjectOAuthModule($this->httpClient);
    }

    /**
     * Create a new query builder for a table
     */
    public function table(string $tableName): QueryBuilder
    {
        if (empty($tableName)) {
            throw new ValidationException('Table name cannot be empty');
        }

        return new QueryBuilder($this->httpClient, $tableName);
    }

    /**
     * Convenience method for SELECT operations
     */
    public function select(string $tableName): array
    {
        $response = $this->table($tableName)->execute();
        return $response->getData()['data'] ?? [];
    }

    /**
     * Convenience method for INSERT operations
     */
    public function insert(string $tableName, array $data): array
    {
        if (empty($data)) {
            throw new ValidationException('Insert data cannot be empty');
        }

        return $this->table($tableName)->insert($data);
    }

    /**
     * Convenience method for UPDATE operations
     */
    public function update(string $tableName, array $where, array $data): array
    {
        if (empty($where)) {
            throw new ValidationException('UPDATE operations require WHERE conditions');
        }
        
        if (empty($data)) {
            throw new ValidationException('Update data cannot be empty');
        }

        $query = $this->table($tableName);
        
        // Apply where conditions
        foreach ($where as $field => $value) {
            $query = $query->eq($field, $value);
        }
        
        return $query->update($data);
    }

    /**
     * Convenience method for DELETE operations
     */
    public function delete(string $tableName, array $where): array
    {
        if (empty($where)) {
            throw new ValidationException('DELETE operations require WHERE conditions');
        }

        $query = $this->table($tableName);
        
        // Apply where conditions
        foreach ($where as $field => $value) {
            $query = $query->eq($field, $value);
        }
        
        return $query->delete();
    }

    /**
     * Convenience method for COUNT operations
     */
    public function count(string $tableName, ?array $where = null): int
    {
        $query = $this->table($tableName);
        
        // Apply where conditions if provided
        if ($where) {
            foreach ($where as $field => $value) {
                $query = $query->eq($field, $value);
            }
        }
        
        return $query->count();
    }

    /**
     * Health check / ping
     */
    public function ping(): array
    {
        $response = $this->httpClient->get('/health');
        return $response->getData();
    }

    /**
     * Update API key
     */
    public function updateApiKey(string $apiKey): void
    {
        if (empty($apiKey)) {
            throw new ValidationException('API key cannot be empty');
        }

        $this->apiKey = $apiKey;
        $this->httpClient->updateApiKey($apiKey);
    }

    /**
     * Get current API key
     */
    public function getApiKey(): string
    {
        return $this->apiKey;
    }

    /**
     * Batch operations
     */
    public function batch(array $operations): array
    {
        if (empty($operations)) {
            throw new ValidationException('Batch operations cannot be empty');
        }

        // Validate each operation
        foreach ($operations as $i => $operation) {
            if (!isset($operation['type'], $operation['table'])) {
                throw new ValidationException("Operation {$i} is missing required 'type' or 'table' field");
            }

            $validTypes = ['select', 'insert', 'update', 'delete'];
            if (!in_array($operation['type'], $validTypes)) {
                throw new ValidationException("Operation {$i} has invalid type: {$operation['type']}");
            }

            // Validate DELETE and UPDATE operations have WHERE conditions
            if (in_array($operation['type'], ['update', 'delete']) && empty($operation['where'])) {
                throw new ValidationException("Operation {$i} ({$operation['type']}) requires WHERE conditions");
            }

            // Validate INSERT and UPDATE operations have data
            if (in_array($operation['type'], ['insert', 'update']) && empty($operation['data'])) {
                throw new ValidationException("Operation {$i} ({$operation['type']}) requires data");
            }
        }

        $response = $this->httpClient->post('/batch', ['operations' => $operations]);
        return $response->getData()['results'] ?? [];
    }

    /**
     * Transaction support
     */
    public function transaction(callable $callback)
    {
        // Begin transaction
        $response = $this->httpClient->post('/transactions/begin');
        $transactionId = $response->getData()['transaction_id'] ?? null;

        if (!$transactionId) {
            throw new AppAtOnceException('Failed to begin transaction');
        }

        try {
            // Set transaction ID for this request
            $this->httpClient->setTransactionId($transactionId);
            
            // Execute callback with this client instance
            $result = $callback($this);
            
            // Commit transaction
            $this->httpClient->post("/transactions/{$transactionId}/commit");
            
            return $result;

        } catch (\Exception $e) {
            // Rollback transaction
            try {
                $this->httpClient->post("/transactions/{$transactionId}/rollback");
            } catch (\Exception $rollbackException) {
                // Log rollback failure but don't mask original exception
                error_log("Failed to rollback transaction {$transactionId}: " . $rollbackException->getMessage());
            }
            
            throw $e;
        } finally {
            // Clear transaction ID
            $this->httpClient->clearTransactionId();
        }
    }

    /**
     * Connection state management
     */
    public function onConnectionChange(callable $callback): callable
    {
        return $this->realtime->onConnectionStateChange($callback);
    }

    /**
     * Error handling
     */
    public function onError(callable $callback): callable
    {
        return $this->realtime->onError($callback);
    }

    /**
     * Disconnect and cleanup
     */
    public function disconnect(): void
    {
        if ($this->realtime->isConnected()) {
            $this->realtime->disconnect();
        }
    }

    /**
     * Get the underlying HTTP client
     */
    public function getHttpClient(): HttpClient
    {
        return $this->httpClient;
    }

    /**
     * Static factory methods
     */
    public static function create(string $apiKey, ?int $timeout = null, ?string $baseUrl = null): self
    {
        return new self($apiKey, $timeout, $baseUrl);
    }

    /**
     * Create client with API key from environment
     */
    public static function createFromEnvironment(?int $timeout = null, ?string $baseUrl = null): self
    {
        $apiKey = $_ENV[Constants::ENV_API_KEY] ?? $_SERVER[Constants::ENV_API_KEY] ?? null;
        
        if (!$apiKey) {
            throw new ValidationException(
                'API key not found in environment. Set ' . Constants::ENV_API_KEY . ' environment variable.'
            );
        }

        return new self($apiKey, $timeout, $baseUrl);
    }

    /**
     * Create client with credentials (for authentication)
     */
    public static function createWithCredentials(string $email, string $password, ?int $timeout = null, ?string $baseUrl = null): self
    {
        if (empty($email) || empty($password)) {
            throw new ValidationException('Email and password are required');
        }

        // Create temporary client for authentication
        $tempClient = new self('temp-key', $timeout, $baseUrl);

        try {
            $response = $tempClient->auth->signIn([
                'email' => $email,
                'password' => $password,
            ]);

            // Check if response contains access_token (successful auth)
            if (isset($response['access_token'])) {
                $tempClient->updateApiKey($response['access_token']);
                return $tempClient;
            } else {
                throw new AppAtOnceException('Authentication failed or MFA required');
            }
        } catch (\Exception $e) {
            throw new AppAtOnceException('Authentication failed: ' . $e->getMessage(), 0, $e);
        }
    }

    /**
     * Get SDK version
     */
    public static function getVersion(): string
    {
        return Constants::VERSION;
    }

    /**
     * Get SDK user agent
     */
    public static function getUserAgent(): string
    {
        return Constants::getUserAgent();
    }

    /**
     * Check if debug mode is enabled
     */
    public static function isDebugEnabled(): bool
    {
        return Constants::isDebugEnabled();
    }
}