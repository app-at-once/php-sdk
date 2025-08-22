<?php

namespace AppAtOnce\Modules;

use AppAtOnce\Core\HttpClient;

class SchemaModule extends BaseModule
{
    private RealtimeModule $realtime;

    public function __construct(HttpClient $httpClient, RealtimeModule $realtime)
    {
        parent::__construct($httpClient);
        $this->realtime = $realtime;
    }

    protected function getBaseEndpoint(): string
    {
        return '/schema';
    }

    public function createTable(string $tableName, array $columns): array
    {
        return $this->post('/tables', ['name' => $tableName, 'columns' => $columns]);
    }

    public function listTables(): array
    {
        return $this->get('/tables');
    }

    public function getTable(string $tableName): array
    {
        return $this->get("/tables/{$tableName}");
    }

    public function updateTable(string $tableName, array $changes): array
    {
        return $this->patch("/tables/{$tableName}", $changes);
    }

    public function deleteTable(string $tableName): array
    {
        return $this->delete("/tables/{$tableName}");
    }
}