<?php
/**
 * AppAtOnce PHP SDK - Storage and File Operations Examples
 */

require_once __DIR__ . '/../vendor/autoload.php';

use AppAtOnce\AppAtOnceClient;

$client = AppAtOnceClient::create('your-api-key-here');

try {
    // Upload a file
    $uploadResult = $client->storage->upload([
        'file' => '/path/to/local/file.pdf',
        'folder' => 'documents',
        'public' => true,
        'metadata' => [
            'category' => 'reports',
            'year' => 2024
        ]
    ]);
    echo "File uploaded: {$uploadResult['url']}\n";
    echo "File ID: {$uploadResult['id']}\n";

    // Upload file from URL
    $urlUpload = $client->storage->uploadFromUrl([
        'url' => 'https://example.com/image.jpg',
        'folder' => 'images',
        'filename' => 'downloaded-image.jpg'
    ]);
    echo "File uploaded from URL: {$urlUpload['url']}\n";

    // Upload base64 encoded file
    $base64Content = base64_encode(file_get_contents('/path/to/file.txt'));
    $base64Upload = $client->storage->uploadBase64([
        'content' => $base64Content,
        'filename' => 'text-file.txt',
        'folder' => 'texts',
        'mime_type' => 'text/plain'
    ]);
    echo "Base64 file uploaded: {$base64Upload['url']}\n";

    // List files in a folder
    $files = $client->storage->listFiles([
        'folder' => 'documents',
        'limit' => 20,
        'offset' => 0
    ]);
    echo "Files in documents folder:\n";
    foreach ($files['files'] as $file) {
        echo "- {$file['name']} ({$file['size']} bytes)\n";
    }

    // Get file metadata
    $fileInfo = $client->storage->getFile($uploadResult['id']);
    echo "File info:\n";
    echo "- Name: {$fileInfo['name']}\n";
    echo "- Size: {$fileInfo['size']} bytes\n";
    echo "- Type: {$fileInfo['mime_type']}\n";
    echo "- Created: {$fileInfo['created_at']}\n";

    // Download a file
    $downloadContent = $client->storage->download($uploadResult['id']);
    file_put_contents('/path/to/downloaded/file.pdf', $downloadContent);
    echo "File downloaded successfully\n";

    // Get signed URL for temporary access
    $signedUrl = $client->storage->getSignedUrl([
        'file_id' => $uploadResult['id'],
        'expires_in' => 3600 // 1 hour
    ]);
    echo "Signed URL (valid for 1 hour): {$signedUrl['url']}\n";

    // Move/rename file
    $moved = $client->storage->moveFile([
        'file_id' => $uploadResult['id'],
        'new_path' => 'archives/2024/report.pdf'
    ]);
    echo "File moved to: {$moved['path']}\n";

    // Copy file
    $copied = $client->storage->copyFile([
        'file_id' => $uploadResult['id'],
        'destination' => 'backups/report-copy.pdf'
    ]);
    echo "File copied to: {$copied['path']}\n";

    // Update file metadata
    $updated = $client->storage->updateFile($uploadResult['id'], [
        'metadata' => [
            'category' => 'archived',
            'reviewed' => true,
            'reviewer' => 'John Doe'
        ]
    ]);
    echo "File metadata updated\n";

    // Search files
    $searchResults = $client->storage->searchFiles([
        'query' => 'report',
        'folder' => 'documents',
        'mime_types' => ['application/pdf'],
        'metadata' => ['year' => 2024]
    ]);
    echo "Search found {$searchResults['total']} files\n";

    // Create folder
    $folder = $client->storage->createFolder([
        'path' => 'projects/2024/q1',
        'public' => false
    ]);
    echo "Folder created: {$folder['path']}\n";

    // List folders
    $folders = $client->storage->listFolders([
        'parent' => 'projects'
    ]);
    echo "Subfolders in projects:\n";
    foreach ($folders['folders'] as $folder) {
        echo "- {$folder['name']}/\n";
    }

    // Delete folder
    $client->storage->deleteFolder('projects/2024/q1');
    echo "Folder deleted\n";

    // Image operations
    // Resize image
    $resized = $client->storage->transformImage([
        'file_id' => $urlUpload['id'],
        'operations' => [
            'resize' => ['width' => 800, 'height' => 600],
            'format' => 'webp',
            'quality' => 85
        ]
    ]);
    echo "Resized image: {$resized['url']}\n";

    // Generate thumbnails
    $thumbnails = $client->storage->generateThumbnails([
        'file_id' => $urlUpload['id'],
        'sizes' => [
            ['width' => 150, 'height' => 150, 'suffix' => 'thumb'],
            ['width' => 300, 'height' => 300, 'suffix' => 'medium'],
            ['width' => 600, 'height' => 600, 'suffix' => 'large']
        ]
    ]);
    echo "Generated " . count($thumbnails['thumbnails']) . " thumbnails\n";

    // Compress file
    $compressed = $client->storage->compressFile([
        'file_id' => $uploadResult['id'],
        'format' => 'zip'
    ]);
    echo "File compressed: {$compressed['url']}\n";

    // Extract archive
    $extracted = $client->storage->extractArchive([
        'file_id' => $compressed['id'],
        'destination' => 'extracted/'
    ]);
    echo "Archive extracted, {$extracted['file_count']} files\n";

    // Get storage statistics
    $stats = $client->storage->getStorageStats();
    echo "Storage usage:\n";
    echo "- Used: " . ($stats['used'] / 1024 / 1024) . " MB\n";
    echo "- Limit: " . ($stats['limit'] / 1024 / 1024) . " MB\n";
    echo "- Files: {$stats['file_count']}\n";

    // Bulk operations
    // Bulk upload
    $bulkUpload = $client->storage->bulkUpload([
        'files' => [
            ['path' => '/path/to/file1.pdf', 'folder' => 'bulk'],
            ['path' => '/path/to/file2.jpg', 'folder' => 'bulk'],
            ['path' => '/path/to/file3.txt', 'folder' => 'bulk']
        ]
    ]);
    echo "Bulk uploaded " . count($bulkUpload['files']) . " files\n";

    // Bulk delete
    $bulkDelete = $client->storage->bulkDelete([
        'file_ids' => array_column($bulkUpload['files'], 'id')
    ]);
    echo "Bulk deleted {$bulkDelete['deleted']} files\n";

    // Set file permissions
    $permissions = $client->storage->setFilePermissions([
        'file_id' => $uploadResult['id'],
        'permissions' => [
            'public' => false,
            'users' => ['user1@example.com', 'user2@example.com'],
            'roles' => ['editor', 'viewer']
        ]
    ]);
    echo "File permissions updated\n";

    // Create shareable link
    $shareLink = $client->storage->createShareLink([
        'file_id' => $uploadResult['id'],
        'expires_at' => date('Y-m-d H:i:s', strtotime('+7 days')),
        'password' => 'secure123',
        'max_downloads' => 10
    ]);
    echo "Share link created: {$shareLink['url']}\n";

    // File versioning
    // Upload new version
    $newVersion = $client->storage->uploadVersion([
        'file_id' => $uploadResult['id'],
        'file' => '/path/to/updated/file.pdf',
        'comment' => 'Updated figures in section 3'
    ]);
    echo "New version uploaded: v{$newVersion['version']}\n";

    // List file versions
    $versions = $client->storage->listVersions($uploadResult['id']);
    echo "File has " . count($versions['versions']) . " versions\n";

    // Restore previous version
    $restored = $client->storage->restoreVersion([
        'file_id' => $uploadResult['id'],
        'version' => 1
    ]);
    echo "Restored to version {$restored['version']}\n";

    // Delete file
    $client->storage->deleteFile($uploadResult['id']);
    echo "File deleted\n";

    // Empty trash
    $client->storage->emptyTrash();
    echo "Trash emptied\n";

} catch (Exception $e) {
    echo "Error: " . $e->getMessage() . "\n";
}