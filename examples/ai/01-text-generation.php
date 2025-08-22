#!/usr/bin/env php
<?php

/**
 * Basic Text Generation Features
 * 
 * Demonstrates:
 * - Text generation
 * - Chat conversations (single and multi-turn)
 * 
 * Run: php ai/01-text-generation.php
 */

require_once __DIR__ . '/../../vendor/autoload.php';

use AppAtOnce\AppAtOnceClient;
use AppAtOnce\Exceptions\AppAtOnceException;

// Get API key from environment or use a test key
$API_KEY = $_ENV['APPATONCE_API_KEY'] ?? getenv('APPATONCE_API_KEY') ?? null;
if (!$API_KEY) {
    echo "❌ Please set APPATONCE_API_KEY environment variable\n";
    echo "Example: export APPATONCE_API_KEY='your-api-key-here'\n";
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
    
    echo "📝 BASIC TEXT GENERATION FEATURES\n\n";

    try {
        // 1. Text Generation
        echo "1. Simple text generation...\n";
        $generated = $client->ai->generateText('Write a motivational quote about learning');
        printResult('Generated Text', $generated['result'] ?? $generated);

        // 2. Chat Conversation (Single Turn)
        echo "\n2. Single-turn chat conversation...\n";
        $chatResponse = $client->ai->chat([
            ['role' => 'system', 'content' => 'You are a helpful coding assistant.'],
            ['role' => 'user', 'content' => 'What is the difference between isset() and empty() in PHP?']
        ]);
        printResult('Chat Response', $chatResponse['result'] ?? $chatResponse);

        // 3. Multi-turn Conversation
        echo "\n3. Multi-turn conversation...\n";
        $conversation = [
            ['role' => 'system', 'content' => 'You are a helpful assistant.'],
            ['role' => 'user', 'content' => 'What is PHP?'],
            ['role' => 'assistant', 'content' => 'PHP is a popular server-side scripting language designed for web development.'],
            ['role' => 'user', 'content' => 'What are its main use cases?']
        ];
        $followUp = $client->ai->chat($conversation);
        printResult('Follow-up Response', $followUp['result'] ?? $followUp);

        // 4. Text generation with options
        echo "\n4. Text generation with options...\n";
        $customGenerated = $client->ai->generateText(
            'Write a haiku about programming',
            [
                'max_tokens' => 50,
                'temperature' => 0.7
            ]
        );
        printResult('Haiku', $customGenerated['result'] ?? $customGenerated);

        echo "\n✅ Text generation examples completed!\n";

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