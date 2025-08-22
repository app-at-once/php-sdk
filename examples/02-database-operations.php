<?php
/**
 * AppAtOnce PHP SDK - Database Operations Examples
 */

require_once __DIR__ . '/../vendor/autoload.php';

use AppAtOnce\AppAtOnceClient;

$client = AppAtOnceClient::create('your-api-key-here');

try {
    // Simple SELECT query
    $users = $client->select('users');
    echo "Total users: " . count($users) . "\n";

    // Using QueryBuilder for complex queries
    $query = $client->table('products')
        ->select('id', 'name', 'price', 'category')
        ->where('category', 'electronics')
        ->where('price', '>', 100)
        ->orderBy('price', 'desc')
        ->limit(10);
    
    $products = $query->execute();
    echo "Found " . count($products['data']) . " products\n";

    // INSERT operation
    $newProduct = $client->insert('products', [
        'name' => 'iPhone 15 Pro',
        'price' => 999.99,
        'category' => 'electronics',
        'stock' => 50,
        'description' => 'Latest iPhone model'
    ]);
    echo "Product created with ID: {$newProduct['id']}\n";

    // Batch INSERT
    $multipleProducts = $client->table('products')->insertMany([
        ['name' => 'iPad Pro', 'price' => 799, 'category' => 'electronics'],
        ['name' => 'MacBook Air', 'price' => 1199, 'category' => 'electronics'],
        ['name' => 'AirPods Pro', 'price' => 249, 'category' => 'accessories']
    ]);
    echo "Inserted " . count($multipleProducts) . " products\n";

    // UPDATE operation
    $updated = $client->update('products', 
        ['id' => $newProduct['id']], 
        ['price' => 899.99, 'stock' => 45]
    );
    echo "Product updated\n";

    // Complex UPDATE with QueryBuilder
    $client->table('products')
        ->where('category', 'electronics')
        ->where('price', '>', 1000)
        ->update(['discount' => 0.1]);
    echo "Applied discount to expensive electronics\n";

    // DELETE operation
    $client->delete('products', ['id' => $newProduct['id']]);
    echo "Product deleted\n";

    // Advanced QueryBuilder operations
    
    // Using comparison operators
    $expensiveProducts = $client->table('products')
        ->gt('price', 500)           // Greater than
        ->lte('stock', 10)           // Less than or equal
        ->ne('status', 'discontinued') // Not equal
        ->execute();

    // Using LIKE for pattern matching
    $searchResults = $client->table('products')
        ->like('name', '%phone%')
        ->orWhere('description', 'like', '%mobile%')
        ->execute();

    // Using IN operator
    $categories = ['electronics', 'accessories', 'computers'];
    $categoryProducts = $client->table('products')
        ->in('category', $categories)
        ->execute();

    // NULL checks
    $productsWithoutImages = $client->table('products')
        ->isNull('image_url')
        ->execute();

    // BETWEEN range queries
    $midRangeProducts = $client->table('products')
        ->between('price', 100, 500)
        ->execute();

    // Aggregation functions
    $totalProducts = $client->table('products')->count();
    echo "Total products: $totalProducts\n";

    $avgPrice = $client->table('products')
        ->where('category', 'electronics')
        ->avg('price');
    echo "Average electronics price: $$avgPrice\n";

    $totalRevenue = $client->table('orders')->sum('total_amount');
    echo "Total revenue: $$totalRevenue\n";

    $highestPrice = $client->table('products')->max('price');
    $lowestPrice = $client->table('products')->min('price');
    echo "Price range: $$lowestPrice - $$highestPrice\n";

    // Pagination
    $page1 = $client->table('products')
        ->paginate(1, 20)  // Page 1, 20 items per page
        ->execute();

    $page2 = $client->table('products')
        ->paginate(2, 20)  // Page 2
        ->execute();

    // JOINs for related data
    $ordersWithCustomers = $client->table('orders')
        ->select('orders.*', 'customers.name', 'customers.email')
        ->leftJoin('customers', 'orders.customer_id = customers.id')
        ->where('orders.status', 'completed')
        ->orderBy('orders.created_at', 'desc')
        ->limit(50)
        ->execute();

    // GROUP BY with HAVING
    $topCategories = $client->table('products')
        ->select('category')
        ->groupBy('category')
        ->having('category', '!=', 'uncategorized')
        ->execute();

    // Search functionality
    $searchResults = $client->table('products')
        ->search('wireless headphones', [
            'fields' => ['name', 'description'],
            'highlight' => true,
            'limit' => 20
        ]);
    echo "Search found " . count($searchResults['data']) . " results\n";

    // Transactions for data consistency
    $result = $client->transaction(function ($client) {
        // All operations here are wrapped in a transaction
        
        // Create order
        $order = $client->insert('orders', [
            'customer_id' => 123,
            'total_amount' => 299.99,
            'status' => 'pending'
        ]);

        // Add order items
        $client->insert('order_items', [
            'order_id' => $order['id'],
            'product_id' => 456,
            'quantity' => 2,
            'price' => 149.99
        ]);

        // Update product stock
        $client->table('products')
            ->where('id', 456)
            ->update(['stock' => ['$decrement' => 2]]);

        return $order;
    });
    echo "Transaction completed, order ID: {$result['id']}\n";

    // Batch operations for better performance
    $batchResults = $client->batch([
        [
            'type' => 'select',
            'table' => 'users',
            'where' => [['field' => 'status', 'operator' => 'eq', 'value' => 'active']],
            'limit' => 10
        ],
        [
            'type' => 'insert',
            'table' => 'logs',
            'data' => ['action' => 'batch_query', 'timestamp' => time()]
        ],
        [
            'type' => 'update',
            'table' => 'settings',
            'where' => [['field' => 'key', 'operator' => 'eq', 'value' => 'last_batch']],
            'data' => ['value' => date('Y-m-d H:i:s')]
        ]
    ]);
    echo "Batch operations completed: " . count($batchResults) . " operations\n";

    // Get first record
    $firstUser = $client->table('users')
        ->orderBy('created_at', 'asc')
        ->first();
    if ($firstUser) {
        echo "First user: {$firstUser['email']}\n";
    }

    // Check if records exist
    $hasActiveUsers = $client->table('users')
        ->where('status', 'active')
        ->exists();
    echo $hasActiveUsers ? "Active users exist\n" : "No active users\n";

    // Clone query for reuse
    $baseQuery = $client->table('products')
        ->where('status', 'active');
    
    $electronicsQuery = $baseQuery->clone()->where('category', 'electronics');
    $accessoriesQuery = $baseQuery->clone()->where('category', 'accessories');
    
    $electronics = $electronicsQuery->execute();
    $accessories = $accessoriesQuery->execute();

} catch (Exception $e) {
    echo "Error: " . $e->getMessage() . "\n";
}