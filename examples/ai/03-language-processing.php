#!/usr/bin/env php
<?php

/**
 * Language Processing Features
 * 
 * Demonstrates:
 * - Text analysis (sentiment, entities, keywords)
 * - Translation
 * - Summarization
 * - Grammar checking
 * 
 * Run: php ai/03-language-processing.php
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
    
    echo "🔤 LANGUAGE PROCESSING FEATURES\n\n";

    $sampleText = "AppAtOnce is an amazing platform that revolutionizes backend development. " .
                  "It provides unified APIs for database, AI, storage, and more. " .
                  "Developers love using it because it saves time and reduces complexity.";

    try {
        // 1. Sentiment Analysis
        echo "1. Analyzing sentiment...\n";
        $sentiment = $client->ai->analyzeSentiment($sampleText);
        printResult('Sentiment Analysis', $sentiment);

        // 2. Entity Extraction
        echo "\n2. Extracting entities...\n";
        $entities = $client->ai->extractEntities(
            "Tim Cook, CEO of Apple Inc., announced the new iPhone 15 in Cupertino, California on September 12, 2023."
        );
        printResult('Extracted Entities', $entities);

        // 3. Keyword Extraction
        echo "\n3. Extracting keywords...\n";
        $keywords = $client->ai->extractKeywords($sampleText, [
            'max_keywords' => 5
        ]);
        printResult('Keywords', $keywords);

        // 4. Text Summarization
        echo "\n4. Summarizing text...\n";
        $longText = "Artificial Intelligence (AI) has become one of the most transformative technologies " .
                    "of the 21st century. From healthcare to finance, transportation to entertainment, " .
                    "AI is reshaping how we work, live, and interact with the world around us. " .
                    "Machine learning algorithms can now diagnose diseases with accuracy matching or " .
                    "exceeding human doctors, autonomous vehicles are being tested on roads worldwide, " .
                    "and natural language processing has enabled computers to understand and generate " .
                    "human-like text. However, with these advancements come important considerations " .
                    "about ethics, privacy, and the future of human employment. As we continue to " .
                    "develop more sophisticated AI systems, it's crucial that we address these challenges " .
                    "thoughtfully and ensure that AI benefits all of humanity.";
        
        $summary = $client->ai->summarize($longText, [
            'length' => 'short'
        ]);
        printResult('Summary', $summary);

        // 5. Translation
        echo "\n5. Translating text...\n";
        $translation = $client->ai->translate(
            "Hello, how are you today?",
            'spanish',
            ['formality' => 'informal']
        );
        printResult('Spanish Translation', $translation);

        // 6. Grammar Check
        echo "\n6. Checking grammar...\n";
        $grammarCheck = $client->ai->checkGrammar(
            "Me and my friend goes to the store yesterday and buyed some foods."
        );
        printResult('Grammar Check', $grammarCheck);

        // 7. Text Classification
        echo "\n7. Classifying text...\n";
        $classification = $client->ai->classifyText(
            "The stock market showed strong gains today with tech stocks leading the rally.",
            ['business', 'sports', 'technology', 'entertainment', 'politics']
        );
        printResult('Text Classification', $classification);

        // 8. Language Detection
        echo "\n8. Detecting language...\n";
        $languages = [
            "Bonjour, comment allez-vous?",
            "Hola, ¿cómo estás?",
            "こんにちは、元気ですか？",
            "Привет, как дела?"
        ];
        
        foreach ($languages as $text) {
            $detected = $client->ai->detectLanguage($text);
            echo "  Text: '{$text}'\n";
            echo "  Detected: " . json_encode($detected) . "\n";
        }

        // 9. Paraphrasing
        echo "\n9. Paraphrasing text...\n";
        $paraphrased = $client->ai->paraphrase(
            "The quick brown fox jumps over the lazy dog.",
            ['style' => 'formal']
        );
        printResult('Paraphrased Text', $paraphrased);

        // 10. Readability Analysis
        echo "\n10. Analyzing readability...\n";
        $readability = $client->ai->analyzeReadability($sampleText);
        printResult('Readability Analysis', $readability);

        echo "\n✅ Language processing examples completed!\n";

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