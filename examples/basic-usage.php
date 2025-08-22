<?php

require_once __DIR__ . '/../vendor/autoload.php';

use AppAtOnce\AppAtOnceClient;
use AppAtOnce\Exceptions\AppAtOnceException;

// Example: Basic usage of AppAtOnce PHP SDK

try {
    // Create client with API key
    $client = new AppAtOnceClient('your-api-key-here');
    
    // Test connection
    echo "Testing connection...\n";
    $health = $client->ping();
    echo "✓ Connected successfully: " . $health['status'] . "\n\n";
    
    // Example 1: Basic CRUD operations
    echo "=== Basic CRUD Operations ===\n";
    
    // Insert a new user
    echo "Creating user...\n";
    $user = $client->insert('users', [
        'name' => 'John Doe',
        'email' => 'john.doe@example.com',
        'age' => 30,
        'active' => true
    ]);
    echo "✓ User created with ID: " . $user['id'] . "\n";
    
    // Select all users
    echo "Fetching all users...\n";
    $users = $client->select('users');
    echo "✓ Found " . count($users) . " users\n";
    
    // Update user
    echo "Updating user...\n";
    $updated = $client->update('users', ['id' => $user['id']], [
        'name' => 'Jane Doe',
        'age' => 31
    ]);
    echo "✓ User updated\n";
    
    // Count users
    $count = $client->count('users');
    echo "✓ Total users: {$count}\n\n";
    
    // Example 2: Query Builder
    echo "=== Query Builder Examples ===\n";
    
    // Find active users over 25
    $activeAdults = $client->table('users')
        ->select(['name', 'email', 'age'])
        ->eq('active', true)
        ->gte('age', 25)
        ->orderBy('name', 'asc')
        ->limit(10)
        ->get();
    
    echo "✓ Found " . count($activeAdults) . " active adults\n";
    
    // Get user count by age range
    $seniorCount = $client->table('users')
        ->gte('age', 65)
        ->count();
    
    echo "✓ Senior users (65+): {$seniorCount}\n";
    
    // Get average age
    $avgAge = $client->table('users')->avg('age');
    echo "✓ Average age: " . round($avgAge, 1) . " years\n\n";
    
    // Example 3: Authentication
    echo "=== Authentication Example ===\n";
    
    try {
        // Sign up a new user
        $newUser = $client->auth->signUp([
            'email' => 'testuser@example.com',
            'password' => 'SecurePassword123!',
            'name' => 'Test User'
        ]);
        echo "✓ New user registered: " . $newUser['email'] . "\n";
        
        // Sign in
        $session = $client->auth->signIn([
            'email' => 'testuser@example.com',
            'password' => 'SecurePassword123!'
        ]);
        echo "✓ User signed in successfully\n";
        
        // Get current user
        $currentUser = $client->auth->getUser();
        echo "✓ Current user: " . $currentUser['name'] . "\n";
        
    } catch (AppAtOnceException $e) {
        echo "Auth example skipped: " . $e->getMessage() . "\n";
    }
    
    echo "\n";
    
    // Example 4: AI Operations
    echo "=== AI Example ===\n";
    
    try {
        // Generate text
        $textResult = $client->ai->generateText(
            'Write a short greeting message',
            [
                'max_tokens' => 50,
                'temperature' => 0.7
            ]
        );
        echo "✓ AI generated text: " . $textResult['text'] . "\n";
        
        // Analyze sentiment
        $sentiment = $client->ai->analyzeSentiment('I love using AppAtOnce!');
        echo "✓ Sentiment analysis: " . $sentiment['sentiment'] . " (score: " . $sentiment['score'] . ")\n";
        
    } catch (AppAtOnceException $e) {
        echo "AI example skipped: " . $e->getMessage() . "\n";
    }
    
    echo "\n";
    
    // Example 5: Batch Operations
    echo "=== Batch Operations Example ===\n";
    
    $batchResults = $client->batch([
        [
            'type' => 'insert',
            'table' => 'products',
            'data' => ['name' => 'Product A', 'price' => 29.99]
        ],
        [
            'type' => 'insert',
            'table' => 'products', 
            'data' => ['name' => 'Product B', 'price' => 39.99]
        ],
        [
            'type' => 'select',
            'table' => 'products'
        ]
    ]);
    
    echo "✓ Batch operations completed: " . count($batchResults) . " operations\n";
    
    // Example 6: Transaction
    echo "\n=== Transaction Example ===\n";
    
    $transactionResult = $client->transaction(function($tx) {
        // Insert user and profile in a transaction
        $user = $tx->insert('users', [
            'name' => 'Transaction User',
            'email' => 'tx.user@example.com'
        ]);
        
        $profile = $tx->insert('user_profiles', [
            'user_id' => $user['id'],
            'bio' => 'Created in transaction',
            'website' => 'https://example.com'
        ]);
        
        return ['user' => $user, 'profile' => $profile];
    });
    
    echo "✓ Transaction completed - User ID: " . $transactionResult['user']['id'] . "\n";
    
    // Clean up - delete test user
    echo "\n=== Cleanup ===\n";
    $client->delete('users', ['email' => 'john.doe@example.com']);
    echo "✓ Test data cleaned up\n";
    
    echo "\n🎉 All examples completed successfully!\n";
    
} catch (AppAtOnceException $e) {
    echo "❌ Error: " . $e->getMessage() . "\n";
    echo "Code: " . $e->getCode() . "\n";
    
    if ($e->getErrors()) {
        echo "Validation errors:\n";
        print_r($e->getErrors());
    }
} catch (Exception $e) {
    echo "❌ Unexpected error: " . $e->getMessage() . "\n";
}