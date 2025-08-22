<?php
/**
 * AppAtOnce PHP SDK - Realtime WebSocket Examples
 */

require_once __DIR__ . '/../vendor/autoload.php';

use AppAtOnce\AppAtOnceClient;

$client = AppAtOnceClient::create('your-api-key-here');

try {
    // Connect to realtime service
    $client->realtime->connect();
    echo "Connected to realtime service\n";

    // Subscribe to a channel
    $channel = $client->realtime->channel('chat-room-123');
    
    // Listen for messages
    $channel->on('message', function ($data) {
        echo "New message: {$data['text']} from {$data['user']}\n";
    });

    // Listen for user presence
    $channel->on('presence', function ($data) {
        echo "User {$data['user']} {$data['action']}\n"; // joined/left
    });

    // Send a message to the channel
    $channel->send('message', [
        'text' => 'Hello everyone!',
        'user' => 'John',
        'timestamp' => time()
    ]);

    // Database realtime subscriptions
    // Listen to INSERT events on a table
    $client->realtime->subscribe('products', 'INSERT', function ($data) {
        echo "New product added: {$data['new']['name']}\n";
    });

    // Listen to UPDATE events with filters
    $client->realtime->subscribe('orders', 'UPDATE', function ($data) {
        echo "Order {$data['new']['id']} updated\n";
        echo "Status changed from {$data['old']['status']} to {$data['new']['status']}\n";
    }, [
        'filter' => 'status=eq.completed'
    ]);

    // Listen to DELETE events
    $client->realtime->subscribe('users', 'DELETE', function ($data) {
        echo "User {$data['old']['email']} deleted\n";
    });

    // Listen to all changes on a table
    $client->realtime->subscribe('inventory', '*', function ($data) {
        echo "Inventory change: {$data['type']} on item {$data['new']['sku'] ?? $data['old']['sku']}\n";
    });

    // Presence tracking
    $presence = $client->realtime->presence('online-users');
    
    // Track user presence
    $presence->track([
        'user_id' => 'user123',
        'status' => 'online',
        'last_seen' => time()
    ]);

    // Listen for presence changes
    $presence->on('sync', function ($users) {
        echo "Online users: " . count($users) . "\n";
        foreach ($users as $user) {
            echo "- {$user['user_id']}: {$user['status']}\n";
        }
    });

    $presence->on('join', function ($user) {
        echo "User joined: {$user['user_id']}\n";
    });

    $presence->on('leave', function ($user) {
        echo "User left: {$user['user_id']}\n";
    });

    // Broadcast events
    $client->realtime->broadcast('notification', [
        'title' => 'New Order',
        'message' => 'You have received a new order #1234',
        'priority' => 'high'
    ]);

    // Room management
    $room = $client->realtime->room('meeting-room-456');
    
    // Join room
    $room->join([
        'user_id' => 'user123',
        'name' => 'John Doe',
        'role' => 'participant'
    ]);

    // Send message to room
    $room->send([
        'type' => 'chat',
        'message' => 'Hello from the meeting room!'
    ]);

    // Listen to room events
    $room->on('user_joined', function ($user) {
        echo "{$user['name']} joined the room\n";
    });

    $room->on('user_left', function ($user) {
        echo "{$user['name']} left the room\n";
    });

    $room->on('message', function ($msg) {
        echo "Room message from {$msg['user']['name']}: {$msg['message']}\n";
    });

    // Leave room
    $room->leave();

    // Private channels with authentication
    $privateChannel = $client->realtime->private('user-123-notifications');
    
    $privateChannel->on('notification', function ($notification) {
        echo "Private notification: {$notification['message']}\n";
    });

    // Realtime collaboration features
    // Document collaboration
    $doc = $client->realtime->document('document-789');
    
    // Listen for document changes
    $doc->on('change', function ($change) {
        echo "Document changed at position {$change['position']}: {$change['text']}\n";
    });

    // Send document update
    $doc->update([
        'position' => 100,
        'delete' => 5,
        'insert' => 'new text'
    ]);

    // Cursor tracking
    $doc->updateCursor([
        'user' => 'user123',
        'position' => 150,
        'selection' => ['start' => 150, 'end' => 160]
    ]);

    // Realtime analytics
    $analytics = $client->realtime->analytics('page-views');
    
    $analytics->on('update', function ($data) {
        echo "Current viewers: {$data['count']}\n";
        echo "Top pages:\n";
        foreach ($data['top_pages'] as $page) {
            echo "- {$page['url']}: {$page['views']} views\n";
        }
    });

    // Custom event handlers
    $client->realtime->on('connect', function () {
        echo "Connected to realtime service\n";
    });

    $client->realtime->on('disconnect', function ($reason) {
        echo "Disconnected: {$reason}\n";
    });

    $client->realtime->on('error', function ($error) {
        echo "Realtime error: {$error['message']}\n";
    });

    $client->realtime->on('reconnect', function ($attempt) {
        echo "Reconnecting... Attempt #{$attempt}\n";
    });

    // Realtime file sync
    $fileSync = $client->realtime->fileSync('project-files');
    
    $fileSync->on('file_added', function ($file) {
        echo "File added: {$file['name']}\n";
    });

    $fileSync->on('file_modified', function ($file) {
        echo "File modified: {$file['name']}\n";
    });

    $fileSync->on('file_deleted', function ($file) {
        echo "File deleted: {$file['name']}\n";
    });

    // Realtime notifications
    $notifications = $client->realtime->notifications('user-123');
    
    $notifications->on('new', function ($notification) {
        echo "New notification: {$notification['title']}\n";
        echo "Message: {$notification['body']}\n";
        
        // Mark as read
        $notifications->markAsRead($notification['id']);
    });

    // Realtime search
    $search = $client->realtime->search('products');
    
    $search->on('results', function ($results) {
        echo "Search results updated: " . count($results) . " items\n";
    });

    // Update search query
    $search->query('laptop', [
        'filters' => ['category' => 'electronics'],
        'sort' => 'price_asc'
    ]);

    // Connection state management
    echo "Connection state: " . $client->realtime->getState() . "\n";
    echo "Connected channels: " . count($client->realtime->getChannels()) . "\n";
    echo "Active subscriptions: " . count($client->realtime->getSubscriptions()) . "\n";

    // Cleanup - unsubscribe from specific events
    $client->realtime->unsubscribe('products', 'INSERT');
    
    // Remove all subscriptions for a table
    $client->realtime->removeAllSubscriptions('orders');
    
    // Disconnect from realtime service
    $client->realtime->disconnect();
    echo "Disconnected from realtime service\n";

    // Using callback for connection state changes
    $unsubscribe = $client->onConnectionChange(function ($state) {
        echo "Connection state changed to: {$state}\n";
    });

    // Later, remove the callback
    $unsubscribe();

    // Error handling
    $unsubscribeError = $client->onError(function ($error) {
        echo "Error occurred: {$error['message']}\n";
        // Handle error...
    });

} catch (Exception $e) {
    echo "Error: " . $e->getMessage() . "\n";
} finally {
    // Always disconnect when done
    $client->disconnect();
}