<?php

namespace AppAtOnce\Core;

use AppAtOnce\Constants;
use AppAtOnce\Exceptions\ValidationException;
use AppAtOnce\Types\ApiResponse;

/**
 * Query Builder for fluent database operations
 */
class QueryBuilder
{
    private HttpClient $httpClient;
    private string $tableName;
    private array $wheres = [];
    private array $orWheres = [];
    private array $joins = [];
    private array $selects = [];
    private array $orderBy = [];
    private array $groupBy = [];
    private array $having = [];
    private ?int $limit = null;
    private ?int $offset = null;
    private array $aggregations = [];
    private bool $distinct = false;

    public function __construct(HttpClient $httpClient, string $tableName)
    {
        $this->httpClient = $httpClient;
        $this->tableName = $tableName;
    }

    /**
     * Select specific columns
     */
    public function select(array $columns = ['*']): self
    {
        $this->selects = $columns;
        return $this;
    }

    /**
     * Add distinct clause
     */
    public function distinct(): self
    {
        $this->distinct = true;
        return $this;
    }

    /**
     * Add WHERE condition with equals operator
     */
    public function eq(string $column, $value): self
    {
        return $this->where($column, Constants::OP_EQ, $value);
    }

    /**
     * Add WHERE condition with not equals operator
     */
    public function neq(string $column, $value): self
    {
        return $this->where($column, Constants::OP_NEQ, $value);
    }

    /**
     * Add WHERE condition with greater than operator
     */
    public function gt(string $column, $value): self
    {
        return $this->where($column, Constants::OP_GT, $value);
    }

    /**
     * Add WHERE condition with greater than or equal operator
     */
    public function gte(string $column, $value): self
    {
        return $this->where($column, Constants::OP_GTE, $value);
    }

    /**
     * Add WHERE condition with less than operator
     */
    public function lt(string $column, $value): self
    {
        return $this->where($column, Constants::OP_LT, $value);
    }

    /**
     * Add WHERE condition with less than or equal operator
     */
    public function lte(string $column, $value): self
    {
        return $this->where($column, Constants::OP_LTE, $value);
    }

    /**
     * Add WHERE condition with LIKE operator
     */
    public function like(string $column, string $value): self
    {
        return $this->where($column, Constants::OP_LIKE, $value);
    }

    /**
     * Add WHERE condition with case-insensitive LIKE operator
     */
    public function ilike(string $column, string $value): self
    {
        return $this->where($column, Constants::OP_ILIKE, $value);
    }

    /**
     * Add WHERE condition with IN operator
     */
    public function in(string $column, array $values): self
    {
        return $this->where($column, Constants::OP_IN, $values);
    }

    /**
     * Add WHERE condition with NOT IN operator
     */
    public function notIn(string $column, array $values): self
    {
        return $this->where($column, Constants::OP_NOT_IN, $values);
    }

    /**
     * Add WHERE IS NULL condition
     */
    public function isNull(string $column): self
    {
        return $this->where($column, Constants::OP_IS_NULL, null);
    }

    /**
     * Add WHERE IS NOT NULL condition
     */
    public function isNotNull(string $column): self
    {
        return $this->where($column, Constants::OP_IS_NOT_NULL, null);
    }

    /**
     * Add generic WHERE condition
     */
    public function where(string $column, string $operator, $value): self
    {
        $this->wheres[] = [
            'column' => $column,
            'operator' => $operator,
            'value' => $value,
        ];
        return $this;
    }

    /**
     * Add OR WHERE condition
     */
    public function orWhere(string $column, string $operator, $value): self
    {
        $this->orWheres[] = [
            'column' => $column,
            'operator' => $operator,
            'value' => $value,
        ];
        return $this;
    }

    /**
     * Add ORDER BY clause
     */
    public function orderBy(string $column, string $direction = Constants::ORDER_ASC): self
    {
        if (!in_array(strtolower($direction), [Constants::ORDER_ASC, Constants::ORDER_DESC])) {
            throw new ValidationException("Invalid order direction: {$direction}");
        }

        $this->orderBy[] = [
            'column' => $column,
            'direction' => strtolower($direction),
        ];
        return $this;
    }

    /**
     * Add GROUP BY clause
     */
    public function groupBy(array $columns): self
    {
        $this->groupBy = array_merge($this->groupBy, $columns);
        return $this;
    }

    /**
     * Add HAVING clause
     */
    public function having(string $column, string $operator, $value): self
    {
        $this->having[] = [
            'column' => $column,
            'operator' => $operator,
            'value' => $value,
        ];
        return $this;
    }

    /**
     * Add JOIN clause
     */
    public function join(string $table, string $leftColumn, string $operator, string $rightColumn, string $type = 'INNER'): self
    {
        $this->joins[] = [
            'table' => $table,
            'left_column' => $leftColumn,
            'operator' => $operator,
            'right_column' => $rightColumn,
            'type' => strtoupper($type),
        ];
        return $this;
    }

    /**
     * Add LEFT JOIN clause
     */
    public function leftJoin(string $table, string $leftColumn, string $operator, string $rightColumn): self
    {
        return $this->join($table, $leftColumn, $operator, $rightColumn, 'LEFT');
    }

    /**
     * Add RIGHT JOIN clause
     */
    public function rightJoin(string $table, string $leftColumn, string $operator, string $rightColumn): self
    {
        return $this->join($table, $leftColumn, $operator, $rightColumn, 'RIGHT');
    }

    /**
     * Add INNER JOIN clause
     */
    public function innerJoin(string $table, string $leftColumn, string $operator, string $rightColumn): self
    {
        return $this->join($table, $leftColumn, $operator, $rightColumn, 'INNER');
    }

    /**
     * Set LIMIT clause
     */
    public function limit(int $limit): self
    {
        if ($limit <= 0) {
            throw new ValidationException("Limit must be a positive integer");
        }

        if ($limit > Constants::MAX_PAGE_SIZE) {
            throw new ValidationException("Limit cannot exceed " . Constants::MAX_PAGE_SIZE);
        }

        $this->limit = $limit;
        return $this;
    }

    /**
     * Set OFFSET clause
     */
    public function offset(int $offset): self
    {
        if ($offset < 0) {
            throw new ValidationException("Offset must be non-negative");
        }

        $this->offset = $offset;
        return $this;
    }

    /**
     * Pagination helper
     */
    public function page(int $page, int $pageSize = Constants::DEFAULT_PAGE_SIZE): self
    {
        if ($page <= 0) {
            throw new ValidationException("Page must be a positive integer");
        }

        $this->limit($pageSize);
        $this->offset(($page - 1) * $pageSize);
        return $this;
    }

    /**
     * Execute SELECT query
     */
    public function execute(): ApiResponse
    {
        $query = $this->buildQuery();
        return $this->httpClient->post('/query', $query);
    }

    /**
     * Execute and get results data directly
     */
    public function get(): array
    {
        $response = $this->execute();
        return $response->getData()['data'] ?? [];
    }

    /**
     * Execute and get first result
     */
    public function first(): ?array
    {
        $this->limit(1);
        $results = $this->get();
        return $results[0] ?? null;
    }

    /**
     * Execute INSERT operation
     */
    public function insert(array $data): array
    {
        $payload = [
            'table' => $this->tableName,
            'operation' => 'insert',
            'data' => $data,
        ];

        $response = $this->httpClient->post('/query', $payload);
        return $response->getData();
    }

    /**
     * Execute UPDATE operation
     */
    public function update(array $data): array
    {
        if (empty($this->wheres) && empty($this->orWheres)) {
            throw new ValidationException("UPDATE operations require at least one WHERE condition");
        }

        $payload = [
            'table' => $this->tableName,
            'operation' => 'update',
            'data' => $data,
            'where' => $this->wheres,
            'or_where' => $this->orWheres,
        ];

        $response = $this->httpClient->post('/query', $payload);
        return $response->getData();
    }

    /**
     * Execute DELETE operation
     */
    public function delete(): array
    {
        if (empty($this->wheres) && empty($this->orWheres)) {
            throw new ValidationException("DELETE operations require at least one WHERE condition");
        }

        $payload = [
            'table' => $this->tableName,
            'operation' => 'delete',
            'where' => $this->wheres,
            'or_where' => $this->orWheres,
        ];

        $response = $this->httpClient->post('/query', $payload);
        return $response->getData();
    }

    /**
     * Get count of records
     */
    public function count(string $column = '*'): int
    {
        $this->aggregations[] = [
            'function' => Constants::AGG_COUNT,
            'column' => $column,
        ];

        $response = $this->execute();
        $data = $response->getData();
        return (int) ($data['count'] ?? 0);
    }

    /**
     * Get sum of column
     */
    public function sum(string $column): float
    {
        $this->aggregations[] = [
            'function' => Constants::AGG_SUM,
            'column' => $column,
        ];

        $response = $this->execute();
        $data = $response->getData();
        return (float) ($data['sum'] ?? 0);
    }

    /**
     * Get average of column
     */
    public function avg(string $column): float
    {
        $this->aggregations[] = [
            'function' => Constants::AGG_AVG,
            'column' => $column,
        ];

        $response = $this->execute();
        $data = $response->getData();
        return (float) ($data['avg'] ?? 0);
    }

    /**
     * Get minimum value of column
     */
    public function min(string $column)
    {
        $this->aggregations[] = [
            'function' => Constants::AGG_MIN,
            'column' => $column,
        ];

        $response = $this->execute();
        $data = $response->getData();
        return $data['min'] ?? null;
    }

    /**
     * Get maximum value of column
     */
    public function max(string $column)
    {
        $this->aggregations[] = [
            'function' => Constants::AGG_MAX,
            'column' => $column,
        ];

        $response = $this->execute();
        $data = $response->getData();
        return $data['max'] ?? null;
    }

    /**
     * Build query array for API request
     */
    private function buildQuery(): array
    {
        $query = [
            'table' => $this->tableName,
            'operation' => 'select',
        ];

        if (!empty($this->selects)) {
            $query['select'] = $this->selects;
        }

        if ($this->distinct) {
            $query['distinct'] = true;
        }

        if (!empty($this->wheres)) {
            $query['where'] = $this->wheres;
        }

        if (!empty($this->orWheres)) {
            $query['or_where'] = $this->orWheres;
        }

        if (!empty($this->joins)) {
            $query['joins'] = $this->joins;
        }

        if (!empty($this->orderBy)) {
            $query['order_by'] = $this->orderBy;
        }

        if (!empty($this->groupBy)) {
            $query['group_by'] = $this->groupBy;
        }

        if (!empty($this->having)) {
            $query['having'] = $this->having;
        }

        if ($this->limit !== null) {
            $query['limit'] = $this->limit;
        }

        if ($this->offset !== null) {
            $query['offset'] = $this->offset;
        }

        if (!empty($this->aggregations)) {
            $query['aggregations'] = $this->aggregations;
        }

        return $query;
    }

    /**
     * Clone the query builder for reuse
     */
    public function clone(): self
    {
        $clone = new self($this->httpClient, $this->tableName);
        $clone->wheres = $this->wheres;
        $clone->orWheres = $this->orWheres;
        $clone->joins = $this->joins;
        $clone->selects = $this->selects;
        $clone->orderBy = $this->orderBy;
        $clone->groupBy = $this->groupBy;
        $clone->having = $this->having;
        $clone->limit = $this->limit;
        $clone->offset = $this->offset;
        $clone->aggregations = $this->aggregations;
        $clone->distinct = $this->distinct;
        return $clone;
    }

    /**
     * Reset query builder to initial state
     */
    public function reset(): self
    {
        $this->wheres = [];
        $this->orWheres = [];
        $this->joins = [];
        $this->selects = [];
        $this->orderBy = [];
        $this->groupBy = [];
        $this->having = [];
        $this->limit = null;
        $this->offset = null;
        $this->aggregations = [];
        $this->distinct = false;
        return $this;
    }

    /**
     * Get table name
     */
    public function getTableName(): string
    {
        return $this->tableName;
    }

    /**
     * Convert query to array for debugging
     */
    public function toArray(): array
    {
        return $this->buildQuery();
    }

    /**
     * Convert query to JSON for debugging
     */
    public function toJson(): string
    {
        return json_encode($this->buildQuery(), JSON_PRETTY_PRINT);
    }
}