# AppAtOnce PHP SDK

> [!CAUTION]
> ## 🚨 **PREVIEW MODE** 🚨
> **This is a development preview. Data may be reset. Not for production use.**
> 
> ---

**🔗 <a href="https://appatonce.com" target="_blank">https://appatonce.com</a>**

The official PHP SDK for AppAtOnce - the unified backend platform that combines database, real-time features, AI processing, storage, email, and workflows into one powerful, code-first SDK.

## 🌟 Why AppAtOnce?

**One SDK. Infinite Possibilities.**

- **🚀 Code-First Database** - Define schemas, query with intuitive syntax, real-time subscriptions
- **📊 Advanced Analytics** - Real-time metrics, time-series data, ClickHouse integration, business intelligence
- **🤖 Built-in AI** - Text generation, image creation, embeddings, content analysis
- **⚡ Real-Time Everything** - Database changes, pub/sub channels, presence tracking
- **📦 Smart Storage** - File uploads, image processing, CDN integration
- **📧 Email & Push** - Templates, campaigns, multi-platform notifications
- **🔧 Workflow Engine** - Visual workflows, triggers, automation

## Think More. Build Faster.

Instead of integrating 10+ services (database, cache, file storage, AI APIs, email service, real-time server), use one SDK:

```php
// Traditional approach - multiple services, complex setup
$db = new DatabaseClient();
$cache = new CacheClient();
$storage = new StorageClient();
$ai = new AIClient();
$email = new EmailClient();
$realtime = new RealtimeClient();
// ... and more configuration

// AppAtOnce approach - one client, everything included
$client = new AppAtOnceClient('your-api-key');
// Database, AI, storage, email, real-time - all ready to use
```

## Installation

Install via Composer:

```bash
composer require appatonce/php-sdk
```

## Quick Start

### Get Your API Key

🔑 **Your APPATONCE_API_KEY is automatically generated when you create a project in AppAtOnce**

**Two ways to get your API key:**

1. **Quick Setup** (Recommended for developers):
   - Visit <a href="https://appatonce.com/login" target="_blank">https://appatonce.com/login</a>
   - Sign up or log in to your account
   - Create a new project manually
   - Copy your API key from the project dashboard

2. **No-Code App Creation** (Build complete apps instantly):
   - Visit <a href="https://appatonce.com" target="_blank">https://appatonce.com</a>
   - Describe your app idea in natural language
   - AppAtOnce generates a complete application
   - Your API key is provided with the generated project for further customization

💡 **Both methods give you the same powerful API key** - choose the approach that fits your workflow!

```php
<?php
require_once 'vendor/autoload.php';

use AppAtOnce\AppAtOnceClient;

// Initialize the client
$client = new AppAtOnceClient('your-api-key-here');

// Create a table with intelligent defaults
$client->schema->createTable([
    'name' => 'users',
    'columns' => [
        ['name' => 'id', 'type' => 'uuid', 'primaryKey' => true],
        ['name' => 'email', 'type' => 'varchar', 'unique' => true, 'required' => true],
        ['name' => 'name', 'type' => 'varchar'],
        ['name' => 'created_at', 'type' => 'timestamp', 'defaultValue' => 'now()'],
    ],
]);

// Insert data
$user = $client->table('users')->insert([
    'email' => 'john@example.com',
    'name' => 'John Doe',
]);

// Query with the intuitive WHERE syntax
$users = $client->table('users')
    ->select(['id', 'email', 'name'])
    ->where('email', 'like', '%@example.com')
    ->orderBy('created_at', 'desc')
    ->limit(10)
    ->execute();

echo 'Found: ' . count($users['data']) . ' users' . PHP_EOL;
```

## Feature Status

### ✅ Fully Implemented

#### 🗄️ Database Operations
- **Intuitive WHERE Syntax** - Multiple ways to write conditions
- **Fluent Query Builder** - Chaining, joins, aggregations, pagination
- **Schema Management** - Create/modify tables, indexes, constraints
- **Transactions & Batch Operations** - ACID compliance
- **Search Integration** - Text search with filtering support

#### 📊 Advanced Analytics
- **Real-time Metrics** - COUNT, SUM, AVG, MIN, MAX, DISTINCT operations
- **Time-series Analysis** - Hourly, daily, weekly, monthly aggregations
- **Business Intelligence** - Customer segmentation, conversion funnels, retention analysis
- **Live Dashboard Updates** - WebSocket-powered real-time analytics
- **ClickHouse Integration** - High-performance analytics database
- **Dynamic Filtering** - Complex conditions and custom date ranges

#### ⚡ Real-time Features
- **Database Subscriptions** - Live updates on INSERT/UPDATE/DELETE
- **Channel Messaging** - Pub/sub for custom events
- **Presence Tracking** - Collaborative features with user status
- **Auto-reconnection** - Robust connection management
- **Workflow & Analytics Events** - Real-time monitoring

#### 🤖 AI Integration
- **Text Generation** - Multiple AI models and providers supported
- **Image Generation** - AI-powered image creation with various models
- **Audio Generation** - Text-to-speech, voice cloning
- **Video Generation** - AI video creation (async)
- **Embeddings** - Vector embeddings for semantic search
- **Content Analysis** - Sentiment, SEO, readability scoring
- **Language Processing** - Translation, summarization, entity extraction
- **Content Creation** - Blog posts, social media, marketing copy

#### 📦 Storage & File Management
- **Simple Upload API** - Intuitive `upload()` method
- **File Management** - List, delete, copy, move operations
- **Image Processing** - Resize, optimize, watermarks
- **Public URLs** - Direct file access
- **Bucket Management** - Create, configure, manage buckets

#### 📧 Email & Communications
- **Template System** - Rich templates with variables
- **Campaign Management** - Bulk email sending
- **Contact Lists** - Organize and segment contacts
- **Analytics** - Open rates, click tracking

#### 🔐 Authentication & Security
- **Multi-tenant Auth** - Project-specific user databases
- **OAuth Integration** - Social login providers
- **API Key Management** - Granular permissions
- **Session Management** - Secure token handling

#### 🔧 Workflow Engine
- **Visual Workflows** - Drag-and-drop workflow builder
- **Database Triggers** - Auto-processing on data changes
- **Multi-step Logic** - Complex business rules
- **Event Monitoring** - Real-time execution tracking

#### 🔍 Additional Features
- **Push Notifications** - Multi-platform support
- **Document Processing** - PDF, OCR, format conversion
- **Image Processing** - Advanced manipulation
- **Payment Integration** - Multiple payment providers supported
- **Teams Management** - User groups and permissions
- **WebRTC** - Video/audio calling capabilities

## Database Operations

### Basic CRUD Operations

```php
// Insert data
$user = $client->insert('users', [
    'name' => 'John Doe',
    'email' => 'john@example.com',
    'age' => 30
]);

// Select all users
$users = $client->select('users');

// Update user
$updated = $client->update('users', ['id' => 1], [
    'name' => 'Jane Doe'
]);

// Delete user
$deleted = $client->delete('users', ['id' => 1]);

// Count users
$count = $client->count('users');
```

### Query Builder

```php
// Advanced queries using fluent interface
$adults = $client->table('users')
    ->select(['name', 'email', 'age'])
    ->where('age', '>=', 18)
    ->where('active', '=', true)
    ->orderBy('name', 'asc')
    ->limit(10)
    ->execute();

// Complex query with joins
$userPosts = $client->table('users')
    ->select(['users.name', 'posts.title', 'posts.created_at'])
    ->leftJoin('posts', 'users.id', '=', 'posts.user_id')
    ->where('users.active', '=', true)
    ->orderBy('posts.created_at', 'desc')
    ->execute();

// Aggregations
$totalUsers = $client->table('users')->count();
$avgAge = $client->table('users')->avg('age');
$maxAge = $client->table('users')->max('age');

// Pagination
$page1 = $client->table('users')
    ->page(1, 25) // page 1, 25 items per page
    ->execute();
```

## AI Operations

### Text Generation & Chat

```php
// Generate text
$text = $client->ai->generateText('Write a short story about a robot', [
    'max_tokens' => 500,
    'temperature' => 0.7
]);

// Chat with AI
$response = $client->ai->chat([
    ['role' => 'system', 'content' => 'You are a helpful assistant.'],
    ['role' => 'user', 'content' => 'What is PHP best used for?']
]);

// Generate embeddings for semantic search
$embeddings = $client->ai->generateEmbeddings('Your text here');
```

### Content Creation

```php
// Generate blog post
$blogPost = $client->ai->generateBlogPost('The Future of Web Development', [
    'tone' => 'professional',
    'length' => 'medium',
    'seo_optimized' => true
]);

// Generate social media caption
$caption = $client->ai->generateCaption(
    'Product launch announcement',
    'instagram',
    ['include_hashtags' => true]
);

// Generate marketing copy
$copy = $client->ai->generateMarketingCopy(
    'Smart Home Device',
    'landing_page_hero'
);
```

### Language Processing

```php
// Analyze sentiment
$sentiment = $client->ai->analyzeSentiment('I love this product!');

// Translate text
$translation = $client->ai->translate('Hello world', 'spanish');

// Summarize text
$summary = $client->ai->summarize($longText, ['length' => 'short']);

// Extract entities
$entities = $client->ai->extractEntities($text);
```

## Authentication

```php
// Sign up
$user = $client->auth->signUp([
    'email' => 'user@example.com',
    'password' => 'secure-password',
    'name' => 'John Doe'
]);

// Sign in
$session = $client->auth->signIn([
    'email' => 'user@example.com',
    'password' => 'secure-password'
]);

// Get current user
$currentUser = $client->auth->getUser();

// Sign out
$client->auth->signOut();
```

## File Storage

```php
// Upload file
$file = $client->storage->upload('/path/to/file.pdf', [
    'bucket' => 'documents',
    'public' => true
]);

// Get file URL
$url = $client->storage->getPublicUrl($file['id']);

// List files
$files = $client->storage->list(['bucket' => 'documents']);

// Delete file
$client->storage->delete($file['id']);
```

## Email

```php
// Send email
$email = $client->email->sendEmail([
    'to' => [['email' => 'recipient@example.com', 'name' => 'John Doe']],
    'subject' => 'Hello from AppAtOnce',
    'html' => '<h1>Hello!</h1><p>This is a test email</p>',
    'text' => 'Hello! This is a test email'
]);

// Send template email
$templateEmail = $client->email->sendTemplate('welcome-template', [
    'to' => 'user@example.com',
    'variables' => [
        'name' => 'John Doe',
        'welcome_url' => 'https://app.example.com/welcome'
    ]
]);
```

## Real-time Operations

```php
// Subscribe to table changes
$unsubscribe = $client->realtime->subscribe('users', function($event) {
    echo "Table users changed: " . json_encode($event) . PHP_EOL;
});

// Publish to a channel
$client->realtime->publish('notifications', [
    'type' => 'alert',
    'message' => 'New user signed up!'
]);

// Track presence
$client->realtime->trackPresence('room-123', [
    'user_id' => 'user-1',
    'status' => 'online'
]);
```

## Advanced Features

### Transactions

```php
$result = $client->transaction(function($tx) {
    // All operations within this block are part of the transaction
    $user = $tx->insert('users', ['name' => 'John', 'email' => 'john@example.com']);
    $profile = $tx->insert('profiles', ['user_id' => $user['id'], 'bio' => 'Hello world']);
    
    return ['user' => $user, 'profile' => $profile];
});
```

### Batch Operations

```php
$results = $client->batch([
    [
        'type' => 'insert',
        'table' => 'users',
        'data' => ['name' => 'Alice', 'email' => 'alice@example.com']
    ],
    [
        'type' => 'insert', 
        'table' => 'users',
        'data' => ['name' => 'Bob', 'email' => 'bob@example.com']
    ],
    [
        'type' => 'select',
        'table' => 'users',
        'where' => ['active' => true]
    ]
]);
```

## Configuration

### Environment Variables

```bash
# Required
APPATONCE_API_KEY=your-api-key

# Optional
APPATONCE_BASE_URL=https://your-custom-endpoint.com/api/v1
APPATONCE_DEBUG=true
APPATONCE_TIMEOUT=120
```

### Custom Configuration

```php
// Custom timeout and base URL
$client = new AppAtOnceClient(
    'your-api-key',
    300, // 5 minute timeout
    'https://your-custom-endpoint.com/api/v1'
);

// Create from environment
$client = AppAtOnceClient::createFromEnvironment();

// Create with credentials
$client = AppAtOnceClient::createWithCredentials(
    'user@example.com',
    'password'
);
```

## Error Handling

```php
use AppAtOnce\Exceptions\AppAtOnceException;
use AppAtOnce\Exceptions\ValidationException;
use AppAtOnce\Exceptions\NetworkException;

try {
    $user = $client->insert('users', ['name' => 'John']);
} catch (ValidationException $e) {
    echo "Validation error: " . $e->getMessage();
    print_r($e->getErrors());
} catch (NetworkException $e) {
    echo "Network error: " . $e->getMessage();
} catch (AppAtOnceException $e) {
    echo "AppAtOnce error: " . $e->getMessage();
    echo "Error code: " . $e->getCode();
}
```

## Examples

The `examples/` directory contains comprehensive examples:

- **Basic Usage** - Simple CRUD operations and authentication
- **Advanced Database** - Complex queries, joins, transactions
- **AI Operations** - Text generation, chat, embeddings, content creation
- **Language Processing** - Translation, sentiment analysis, NER
- **File Storage** - Upload, download, image processing
- **Real-time** - WebSocket subscriptions, presence tracking
- **Workflow Engine** - Triggers, automation, multi-step processes

Run examples:

```bash
# Basic usage
php examples/basic-usage.php

# AI examples
php examples/ai/01-text-generation.php
php examples/ai/02-content-creation.php
php examples/ai/03-language-processing.php
php examples/ai/04-embeddings-search.php

# Advanced database
php examples/advanced-database.php
```

## Requirements

- PHP 7.4 or higher
- cURL extension
- JSON extension
- Composer

## Dependencies

- `guzzlehttp/guzzle` - HTTP client
- `firebase/php-jwt` - JWT token handling
- `textalk/websocket-client` - WebSocket support

## Documentation

For complete documentation, visit: [https://docs.appatonce.com/php-sdk](https://docs.appatonce.com/php-sdk)

## Support

- **Issues**: [GitHub Issues](https://github.com/appatonce/php-sdk/issues)
- **Documentation**: [https://docs.appatonce.com](https://docs.appatonce.com)
- **Email**: support@appatonce.com

## License

This SDK is licensed under the MIT License. See [LICENSE](LICENSE) for details.

## Contributing

We welcome contributions! Please see [CONTRIBUTING.md](CONTRIBUTING.md) for guidelines.

## Changelog

See [CHANGELOG.md](CHANGELOG.md) for a list of changes and version history.