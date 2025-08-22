<?php

namespace AppAtOnce\Modules;

/**
 * AI module for artificial intelligence operations
 */
class AIModule extends BaseModule
{
    protected function getBaseEndpoint(): string
    {
        return '/ai';
    }

    /**
     * Generate text using AI
     */
    public function generateText(string $prompt, array $options = []): array
    {
        $params = array_merge(['prompt' => $prompt], $options);
        return $this->post('/text', $params);
    }

    /**
     * Chat with AI (single or multi-turn conversation)
     */
    public function chat(array $messages, array $options = []): array
    {
        $params = array_merge(['messages' => $messages], $options);
        return $this->post('/chat', $params);
    }

    /**
     * Generate embeddings for semantic search
     */
    public function generateEmbeddings($text, array $options = []): array
    {
        $params = array_merge(['text' => $text], $options);
        return $this->post('/embeddings', $params);
    }

    /**
     * Generate a blog post with AI
     */
    public function generateBlogPost(string $topic, array $options = []): array
    {
        $params = array_merge(['topic' => $topic], $options);
        return $this->post('/blog-post', $params);
    }

    /**
     * Generate social media caption
     */
    public function generateCaption(string $content, string $platform, array $options = []): array
    {
        $params = array_merge([
            'content' => $content,
            'platform' => $platform
        ], $options);
        return $this->post('/caption', $params);
    }

    /**
     * Optimize content for a platform
     */
    public function optimizeContent(string $content, string $platform, string $contentType, array $options = []): array
    {
        $params = array_merge([
            'content' => $content,
            'platform' => $platform,
            'contentType' => $contentType
        ], $options);
        return $this->post('/optimize', $params);
    }

    /**
     * Generate script for video/podcast/presentation
     */
    public function generateScript(string $type, string $topic, array $options = []): array
    {
        $params = array_merge([
            'type' => $type,
            'topic' => $topic
        ], $options);
        return $this->post('/script', $params);
    }

    /**
     * Generate marketing copy
     */
    public function generateMarketingCopy(string $product, string $type, array $options = []): array
    {
        $params = array_merge([
            'product' => $product,
            'type' => $type
        ], $options);
        return $this->post('/marketing-copy', $params);
    }

    /**
     * Generate code with AI assistance
     */
    public function generateCode(string $description, string $language, array $options = []): array
    {
        $params = array_merge([
            'description' => $description,
            'language' => $language
        ], $options);
        return $this->post('/code', $params);
    }

    /**
     * Analyze sentiment of text
     */
    public function analyzeSentiment(string $text, array $options = []): array
    {
        $params = array_merge(['text' => $text], $options);
        return $this->post('/sentiment', $params);
    }

    /**
     * Extract entities from text
     */
    public function extractEntities(string $text, array $options = []): array
    {
        $params = array_merge(['text' => $text], $options);
        return $this->post('/entities', $params);
    }

    /**
     * Summarize text
     */
    public function summarize(string $text, array $options = []): array
    {
        $params = array_merge(['text' => $text], $options);
        return $this->post('/summarize', $params);
    }

    /**
     * Translate text
     */
    public function translate(string $text, string $targetLanguage, array $options = []): array
    {
        $params = array_merge([
            'text' => $text,
            'target_language' => $targetLanguage
        ], $options);
        return $this->post('/translate', $params);
    }

    /**
     * Generate image with AI (DALL-E, Stable Diffusion, etc.)
     */
    public function generateImage(string $prompt, array $options = []): array
    {
        $params = array_merge(['prompt' => $prompt], $options);
        return $this->post('/image', $params);
    }

    /**
     * Generate audio/speech from text
     */
    public function generateAudio(string $text, array $options = []): array
    {
        $params = array_merge(['text' => $text], $options);
        return $this->post('/audio', $params);
    }

    /**
     * Generate video with AI (async operation)
     */
    public function generateVideo(string $prompt, array $options = []): array
    {
        $params = array_merge(['prompt' => $prompt], $options);
        return $this->post('/video', $params);
    }

    /**
     * Analyze SEO for content
     */
    public function analyzeSEO(string $content, array $options = []): array
    {
        $params = array_merge(['content' => $content], $options);
        return $this->post('/seo', $params);
    }

    /**
     * Check grammar and spelling
     */
    public function checkGrammar(string $text, array $options = []): array
    {
        $params = array_merge(['text' => $text], $options);
        return $this->post('/grammar', $params);
    }

    /**
     * Extract keywords from text
     */
    public function extractKeywords(string $text, array $options = []): array
    {
        $params = array_merge(['text' => $text], $options);
        return $this->post('/keywords', $params);
    }

    /**
     * Classify text into categories
     */
    public function classifyText(string $text, array $categories = [], array $options = []): array
    {
        $params = array_merge([
            'text' => $text,
            'categories' => $categories
        ], $options);
        return $this->post('/classify', $params);
    }

    /**
     * Answer questions based on context
     */
    public function answerQuestion(string $question, string $context, array $options = []): array
    {
        $params = array_merge([
            'question' => $question,
            'context' => $context
        ], $options);
        return $this->post('/answer', $params);
    }

    /**
     * Paraphrase text
     */
    public function paraphrase(string $text, array $options = []): array
    {
        $params = array_merge(['text' => $text], $options);
        return $this->post('/paraphrase', $params);
    }

    /**
     * Generate product description
     */
    public function generateProductDescription(string $product, array $features = [], array $options = []): array
    {
        $params = array_merge([
            'product' => $product,
            'features' => $features
        ], $options);
        return $this->post('/product-description', $params);
    }

    /**
     * Generate email content
     */
    public function generateEmail(string $purpose, array $details = [], array $options = []): array
    {
        $params = array_merge([
            'purpose' => $purpose,
            'details' => $details
        ], $options);
        return $this->post('/email', $params);
    }

    /**
     * Analyze readability of text
     */
    public function analyzeReadability(string $text, array $options = []): array
    {
        $params = array_merge(['text' => $text], $options);
        return $this->post('/readability', $params);
    }

    /**
     * Detect language of text
     */
    public function detectLanguage(string $text): array
    {
        return $this->post('/detect-language', ['text' => $text]);
    }

    /**
     * Extract structured data from text
     */
    public function extractStructuredData(string $text, array $schema = []): array
    {
        return $this->post('/extract-structured', [
            'text' => $text,
            'schema' => $schema
        ]);
    }
}