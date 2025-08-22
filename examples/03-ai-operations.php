<?php
/**
 * AppAtOnce PHP SDK - AI Operations Examples
 */

require_once __DIR__ . '/../vendor/autoload.php';

use AppAtOnce\AppAtOnceClient;

$client = AppAtOnceClient::create('your-api-key-here');

try {
    // Text completion
    $completion = $client->ai->complete([
        'prompt' => 'Write a professional email to decline a meeting invitation',
        'max_tokens' => 200,
        'temperature' => 0.7
    ]);
    echo "AI Response:\n{$completion['text']}\n\n";

    // Chat conversation
    $chatResponse = $client->ai->chat([
        'messages' => [
            ['role' => 'system', 'content' => 'You are a helpful assistant.'],
            ['role' => 'user', 'content' => 'Explain quantum computing in simple terms']
        ],
        'model' => 'gpt-4',
        'temperature' => 0.8
    ]);
    echo "Chat Response:\n{$chatResponse['message']['content']}\n\n";

    // Generate embeddings for semantic search
    $embedding = $client->ai->generateEmbedding([
        'text' => 'Machine learning is a subset of artificial intelligence',
        'model' => 'text-embedding-ada-002'
    ]);
    echo "Embedding generated with " . count($embedding['vector']) . " dimensions\n";

    // Text analysis
    $analysis = $client->ai->analyzeText([
        'text' => 'I absolutely loved the new product! It exceeded all my expectations.',
        'features' => ['sentiment', 'emotions', 'keywords']
    ]);
    echo "Sentiment: {$analysis['sentiment']['label']} (score: {$analysis['sentiment']['score']})\n";
    echo "Keywords: " . implode(', ', $analysis['keywords']) . "\n\n";

    // Image generation
    $image = $client->ai->generateImage([
        'prompt' => 'A futuristic city with flying cars at sunset, digital art',
        'size' => '1024x1024',
        'n' => 1,
        'quality' => 'hd'
    ]);
    echo "Image generated: {$image['url']}\n";

    // Image analysis
    $imageAnalysis = $client->ai->analyzeImage([
        'image_url' => 'https://example.com/image.jpg',
        'features' => ['objects', 'text', 'faces', 'scene']
    ]);
    echo "Detected objects: " . implode(', ', array_column($imageAnalysis['objects'], 'label')) . "\n";

    // Text-to-speech
    $audio = $client->ai->textToSpeech([
        'text' => 'Hello, this is a text-to-speech example.',
        'voice' => 'alloy',
        'model' => 'tts-1-hd',
        'format' => 'mp3'
    ]);
    file_put_contents('output.mp3', base64_decode($audio['audio']));
    echo "Audio file saved as output.mp3\n";

    // Speech-to-text (transcription)
    $transcription = $client->ai->speechToText([
        'audio_url' => 'https://example.com/audio.mp3',
        'language' => 'en',
        'model' => 'whisper-1'
    ]);
    echo "Transcription: {$transcription['text']}\n";

    // Translation
    $translation = $client->ai->translate([
        'text' => 'Hello, how are you?',
        'target_language' => 'es',
        'source_language' => 'en'
    ]);
    echo "Translation: {$translation['text']}\n";

    // Code generation
    $code = $client->ai->generateCode([
        'prompt' => 'Create a PHP function to validate email addresses',
        'language' => 'php',
        'max_tokens' => 300
    ]);
    echo "Generated code:\n{$code['code']}\n\n";

    // Summarization
    $summary = $client->ai->summarize([
        'text' => 'Long article text here...',
        'max_length' => 100,
        'format' => 'bullets'
    ]);
    echo "Summary:\n{$summary['summary']}\n";

    // Question answering
    $answer = $client->ai->answer([
        'question' => 'What is the capital of France?',
        'context' => 'France is a country in Western Europe. Its capital city is Paris, which is known for the Eiffel Tower.'
    ]);
    echo "Answer: {$answer['answer']}\n";
    echo "Confidence: {$answer['confidence']}\n";

    // Classification
    $classification = $client->ai->classify([
        'text' => 'I need help with my account password',
        'categories' => ['technical_support', 'billing', 'general_inquiry', 'feedback']
    ]);
    echo "Category: {$classification['category']}\n";
    echo "Confidence: {$classification['confidence']}\n";

    // Named Entity Recognition (NER)
    $entities = $client->ai->extractEntities([
        'text' => 'Apple Inc. was founded by Steve Jobs in Cupertino, California in 1976.'
    ]);
    foreach ($entities['entities'] as $entity) {
        echo "Entity: {$entity['text']} - Type: {$entity['type']}\n";
    }

    // Content moderation
    $moderation = $client->ai->moderate([
        'text' => 'Some text to check for inappropriate content',
        'categories' => ['hate', 'violence', 'adult', 'spam']
    ]);
    echo "Safe content: " . ($moderation['is_safe'] ? 'Yes' : 'No') . "\n";
    if (!$moderation['is_safe']) {
        echo "Flagged categories: " . implode(', ', $moderation['flagged_categories']) . "\n";
    }

    // Semantic search
    $searchResults = $client->ai->semanticSearch([
        'query' => 'How to improve customer satisfaction',
        'documents' => [
            'Provide excellent customer service and support',
            'Reduce product prices to attract more customers',
            'Listen to customer feedback and act on it',
            'Improve product quality and reliability'
        ],
        'top_k' => 2
    ]);
    echo "Top matches:\n";
    foreach ($searchResults['results'] as $result) {
        echo "- {$result['document']} (score: {$result['score']})\n";
    }

    // Fine-tuning management
    $fineTuneJob = $client->ai->createFineTune([
        'training_file' => 'file-abc123',
        'model' => 'gpt-3.5-turbo',
        'suffix' => 'custom-model',
        'hyperparameters' => [
            'n_epochs' => 3,
            'batch_size' => 4,
            'learning_rate' => 0.0001
        ]
    ]);
    echo "Fine-tune job created: {$fineTuneJob['id']}\n";

    // Check fine-tune status
    $status = $client->ai->getFineTuneStatus($fineTuneJob['id']);
    echo "Fine-tune status: {$status['status']}\n";

    // List available AI models
    $models = $client->ai->listModels();
    echo "Available models:\n";
    foreach ($models as $model) {
        echo "- {$model['id']}: {$model['description']}\n";
    }

    // AI-powered data extraction
    $extraction = $client->ai->extractData([
        'text' => 'Invoice #12345, Date: 2024-01-15, Amount: $1,234.56, Customer: John Doe',
        'schema' => [
            'invoice_number' => 'string',
            'date' => 'date',
            'amount' => 'number',
            'customer_name' => 'string'
        ]
    ]);
    echo "Extracted data:\n";
    print_r($extraction['data']);

} catch (Exception $e) {
    echo "Error: " . $e->getMessage() . "\n";
}