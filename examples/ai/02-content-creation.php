#!/usr/bin/env php
<?php

/**
 * Content Creation Features
 * 
 * Demonstrates:
 * - Blog post generation
 * - Social media captions
 * - Marketing copy
 * - Product descriptions
 * 
 * Run: php ai/02-content-creation.php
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
    
    echo "✍️ CONTENT CREATION FEATURES\n\n";

    try {
        // 1. Blog Post Generation
        echo "1. Generating blog post...\n";
        $blogPost = $client->ai->generateBlogPost(
            'The Future of Artificial Intelligence in Healthcare',
            [
                'tone' => 'professional',
                'length' => 'medium',
                'keywords' => ['AI', 'healthcare', 'medical technology', 'diagnosis'],
                'include_outline' => true,
                'seo_optimized' => true
            ]
        );
        printResult('Blog Post', [
            'title' => $blogPost['title'] ?? 'Generated Title',
            'outline' => $blogPost['outline'] ?? [],
            'meta_description' => $blogPost['meta_description'] ?? '',
            'content_preview' => substr($blogPost['content'] ?? '', 0, 200) . '...'
        ]);

        // 2. Social Media Caption
        echo "\n2. Generating social media caption...\n";
        $caption = $client->ai->generateCaption(
            'New product launch - Revolutionary AI-powered health monitoring device',
            'instagram',
            [
                'tone' => 'exciting',
                'include_hashtags' => true,
                'max_length' => 150
            ]
        );
        printResult('Instagram Caption', $caption);

        // 3. Marketing Copy
        echo "\n3. Generating marketing copy...\n";
        $marketingCopy = $client->ai->generateMarketingCopy(
            'Smart Home Security System',
            'landing_page_hero',
            [
                'target_audience' => 'homeowners',
                'tone' => 'trustworthy',
                'include_cta' => true
            ]
        );
        printResult('Marketing Copy', $marketingCopy);

        // 4. Product Description
        echo "\n4. Generating product description...\n";
        $productDesc = $client->ai->generateProductDescription(
            'Wireless Noise-Cancelling Headphones',
            [
                '40-hour battery life',
                'Active noise cancellation',
                'Premium audio quality',
                'Comfortable design',
                'Bluetooth 5.0'
            ],
            [
                'tone' => 'professional',
                'length' => 'medium',
                'include_benefits' => true
            ]
        );
        printResult('Product Description', $productDesc);

        // 5. Email Content
        echo "\n5. Generating email content...\n";
        $email = $client->ai->generateEmail(
            'welcome',
            [
                'company_name' => 'TechCorp',
                'user_name' => 'John',
                'product' => 'Premium Plan'
            ],
            [
                'tone' => 'friendly',
                'include_cta' => true
            ]
        );
        printResult('Welcome Email', $email);

        // 6. Video Script
        echo "\n6. Generating video script...\n";
        $script = $client->ai->generateScript(
            'video',
            'Introduction to Machine Learning',
            [
                'duration' => 120, // 2 minutes
                'audience' => 'beginners',
                'style' => 'educational',
                'include_cues' => true
            ]
        );
        printResult('Video Script', [
            'total_duration' => $script['total_duration'] ?? 0,
            'scenes_count' => count($script['scenes'] ?? []),
            'first_scene' => $script['scenes'][0] ?? null
        ]);

        echo "\n✅ Content creation examples completed!\n";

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