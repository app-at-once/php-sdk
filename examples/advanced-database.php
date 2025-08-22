#!/usr/bin/env php
<?php

/**
 * Advanced Database Operations
 * 
 * Demonstrates:
 * - Complex queries with joins
 * - Aggregations
 * - Transactions
 * - Batch operations
 * - Real-time subscriptions
 * 
 * Run: php examples/advanced-database.php
 */

require_once __DIR__ . '/../vendor/autoload.php';

use AppAtOnce\AppAtOnceClient;
use AppAtOnce\Exceptions\AppAtOnceException;

// Get API key from environment
$API_KEY = $_ENV['APPATONCE_API_KEY'] ?? getenv('APPATONCE_API_KEY') ?? null;
if (!$API_KEY) {
    echo "❌ Please set APPATONCE_API_KEY in your .env file or environment\n";
    exit(1);
}

$client = new AppAtOnceClient($API_KEY);

function printResult(string $title, $result): void
{
    echo "\n✨ {$title}\n";
    echo str_repeat('─', 50) . "\n";
    if (is_array($result) || is_object($result)) {
        echo json_encode($result, JSON_PRETTY_PRINT) . "\n";
    } else {
        echo $result . "\n";
    }
}

function main(): void
{
    global $client;
    
    echo "🗄️ ADVANCED DATABASE OPERATIONS\n\n";

    try {
        // 1. Complex Query with Multiple Conditions
        echo "1. Complex query with multiple conditions...\n";
        $users = $client->table('users')
            ->select(['id', 'name', 'email', 'created_at'])
            ->where('active', '=', true)
            ->where('age', '>=', 18)
            ->where('email', 'like', '%@example.com')
            ->orderBy('created_at', 'desc')
            ->limit(10)
            ->execute();
        
        printResult('Filtered Users', [
            'count' => count($users['data'] ?? []),
            'sample' => array_slice($users['data'] ?? [], 0, 2)
        ]);

        // 2. Aggregation Functions
        echo "\n2. Aggregation functions...\n";
        $stats = [
            'total_users' => $client->table('users')->count(),
            'avg_age' => $client->table('users')->avg('age'),
            'min_age' => $client->table('users')->min('age'),
            'max_age' => $client->table('users')->max('age'),
            'total_revenue' => $client->table('orders')->sum('amount')
        ];
        printResult('Statistics', $stats);

        // 3. Join Operations
        echo "\n3. Join operations...\n";
        $userOrders = $client->table('users')
            ->select([
                'users.name',
                'users.email',
                'orders.id as order_id',
                'orders.amount',
                'orders.status'
            ])
            ->leftJoin('orders', 'users.id', '=', 'orders.user_id')
            ->where('orders.status', '=', 'completed')
            ->orderBy('orders.amount', 'desc')
            ->limit(5)
            ->execute();
        
        printResult('User Orders (Top 5)', $userOrders['data'] ?? []);

        // 4. Group By with Having
        echo "\n4. Group by with having clause...\n";
        $topCustomers = $client->table('orders')
            ->select(['user_id', 'COUNT(*) as order_count', 'SUM(amount) as total_spent'])
            ->groupBy('user_id')
            ->having('COUNT(*)', '>', 5)
            ->having('SUM(amount)', '>', 1000)
            ->orderBy('total_spent', 'desc')
            ->execute();
        
        printResult('Top Customers', $topCustomers['data'] ?? []);

        // 5. Batch Operations
        echo "\n5. Batch operations...\n";
        $batchResults = $client->batch([
            [
                'type' => 'insert',
                'table' => 'products',
                'data' => [
                    'name' => 'Product A',
                    'price' => 29.99,
                    'stock' => 100
                ]
            ],
            [
                'type' => 'insert',
                'table' => 'products',
                'data' => [
                    'name' => 'Product B',
                    'price' => 49.99,
                    'stock' => 50
                ]
            ],
            [
                'type' => 'update',
                'table' => 'products',
                'where' => ['name' => 'Product A'],
                'data' => ['stock' => 95]
            ],
            [
                'type' => 'select',
                'table' => 'products',
                'where' => ['price' => ['$lt' => 50]]
            ]
        ]);
        
        printResult('Batch Results', [
            'operations' => count($batchResults),
            'results' => $batchResults
        ]);

        // 6. Transaction Example
        echo "\n6. Transaction example...\n";
        $transactionResult = $client->transaction(function($tx) {
            // Create order
            $order = $tx->insert('orders', [
                'user_id' => 1,
                'amount' => 150.00,
                'status' => 'pending'
            ]);
            
            // Update user's total purchases
            $tx->table('users')
                ->where('id', '=', 1)
                ->update(['total_purchases' => ['$inc' => 150.00]]);
            
            // Add order items
            $tx->insert('order_items', [
                'order_id' => $order['id'],
                'product_id' => 1,
                'quantity' => 2,
                'price' => 75.00
            ]);
            
            return $order;
        });
        
        printResult('Transaction Completed', $transactionResult);

        // 7. Pagination
        echo "\n7. Pagination example...\n";
        $page1 = $client->table('users')
            ->select(['id', 'name', 'email'])
            ->page(1, 5)
            ->execute();
        
        $page2 = $client->table('users')
            ->select(['id', 'name', 'email'])
            ->page(2, 5)
            ->execute();
        
        printResult('Pagination', [
            'page_1_count' => count($page1['data'] ?? []),
            'page_2_count' => count($page2['data'] ?? []),
            'total_pages' => $page1['pagination']['total_pages'] ?? 'N/A'
        ]);

        // 8. Real-time Subscription Setup
        echo "\n8. Real-time subscription setup...\n";
        
        // Subscribe to changes in users table
        $unsubscribe = $client->realtime->subscribe('users', function($event) {
            echo "  [REALTIME] Event: {$event['type']} on users table\n";
            if (isset($event['data'])) {
                echo "  Data: " . json_encode($event['data']) . "\n";
            }
        });
        
        echo "✓ Subscribed to 'users' table changes\n";
        echo "  (Changes will be displayed in real-time)\n";
        
        // Test real-time by inserting a record
        echo "\n  Testing real-time with insert...\n";
        $testUser = $client->insert('users', [
            'name' => 'Real-time Test User',
            'email' => 'realtime@test.com'
        ]);
        
        // Give some time for real-time event
        sleep(1);
        
        // Cleanup
        $client->delete('users', ['id' => $testUser['id']]);
        $unsubscribe(); // Unsubscribe from real-time events
        
        echo "\n✅ Advanced database operations completed!\n";

    } catch (AppAtOnceException $e) {
        echo "\n❌ Error: " . $e->getMessage() . "\n";
        if ($e->getErrors()) {
            echo "Details: " . json_encode($e->getErrors(), JSON_PRETTY_PRINT) . "\n";
        }
    } catch (Exception $e) {
        echo "\n❌ Unexpected error: " . $e->getMessage() . "\n";
    }
}

main();