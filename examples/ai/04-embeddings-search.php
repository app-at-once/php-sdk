#!/usr/bin/env php
<?php

/**
 * Embeddings and Semantic Search
 * 
 * Demonstrates:
 * - Generating embeddings
 * - Semantic search
 * - Question answering
 * 
 * Run: php ai/04-embeddings-search.php
 */

require_once __DIR__ . '/../../vendor/autoload.php';

use AppAtOnce\AppAtOnceClient;
use AppAtOnce\Exceptions\AppAtOnceException;

// Get API key from environment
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
    
    echo "🔍 EMBEDDINGS AND SEMANTIC SEARCH\n\n";

    try {
        // 1. Generate Embeddings for Single Text
        echo "1. Generating embeddings for single text...\n";
        $embedding = $client->ai->generateEmbeddings(
            "AppAtOnce is a unified backend platform for modern applications."
        );
        printResult('Single Embedding', [
            'dimensions' => count($embedding['embeddings'][0] ?? []),
            'first_values' => array_slice($embedding['embeddings'][0] ?? [], 0, 5)
        ]);

        // 2. Generate Embeddings for Multiple Texts
        echo "\n2. Generating embeddings for multiple texts...\n";
        $documents = [
            "AppAtOnce provides database functionality with real-time subscriptions.",
            "The AI module supports text generation and embeddings.",
            "File storage with automatic CDN integration is included.",
            "Email sending with templates and tracking features."
        ];
        
        $embeddings = $client->ai->generateEmbeddings($documents);
        printResult('Multiple Embeddings', [
            'count' => count($embeddings['embeddings'] ?? []),
            'dimensions' => count($embeddings['embeddings'][0] ?? [])
        ]);

        // 3. Question Answering
        echo "\n3. Question answering with context...\n";
        $context = "AppAtOnce is a revolutionary unified backend platform that combines " .
                   "database, AI, storage, email, and real-time features into one SDK. " .
                   "It was created to simplify backend development and reduce the need " .
                   "for multiple services. The platform supports multiple programming " .
                   "languages including Node.js, PHP, Python, and Flutter.";
        
        $questions = [
            "What is AppAtOnce?",
            "What features does it combine?",
            "Which programming languages are supported?"
        ];
        
        foreach ($questions as $question) {
            $answer = $client->ai->answerQuestion($question, $context);
            echo "\n  Q: {$question}\n";
            echo "  A: " . ($answer['answer'] ?? $answer['result'] ?? 'No answer') . "\n";
        }

        // 4. Structured Data Extraction
        echo "\n4. Extracting structured data...\n";
        $unstructuredText = "John Doe, age 30, works as a Software Engineer at TechCorp. " .
                           "His email is john.doe@techcorp.com and phone is +1-555-0123. " .
                           "He has 5 years of experience and specializes in Python and JavaScript.";
        
        $structured = $client->ai->extractStructuredData($unstructuredText, [
            'name' => 'string',
            'age' => 'number',
            'job_title' => 'string',
            'company' => 'string',
            'email' => 'string',
            'phone' => 'string',
            'experience_years' => 'number',
            'skills' => 'array'
        ]);
        printResult('Structured Data', $structured);

        // 5. Semantic Similarity Example
        echo "\n5. Demonstrating semantic similarity concept...\n";
        $referenceText = "Machine learning is transforming healthcare";
        $comparisons = [
            "AI is revolutionizing medical diagnosis",  // High similarity
            "Deep learning improves patient care",       // High similarity
            "The weather is nice today",                // Low similarity
            "Pizza is my favorite food"                 // Low similarity
        ];
        
        echo "Reference: '{$referenceText}'\n";
        echo "\nGenerating embeddings for similarity comparison...\n";
        
        // In a real scenario, you would:
        // 1. Generate embeddings for all texts
        // 2. Calculate cosine similarity between reference and each comparison
        // 3. Sort by similarity score
        
        $refEmbedding = $client->ai->generateEmbeddings($referenceText);
        $compEmbeddings = $client->ai->generateEmbeddings($comparisons);
        
        echo "✓ Embeddings generated for " . (count($comparisons) + 1) . " texts\n";
        echo "  (In production, calculate cosine similarity to find most similar texts)\n";

        echo "\n✅ Embeddings and search examples completed!\n";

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