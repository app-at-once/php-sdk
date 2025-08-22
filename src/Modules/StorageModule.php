<?php

namespace AppAtOnce\Modules;

/**
 * Storage module for file management
 */
class StorageModule extends BaseModule
{
    protected function getBaseEndpoint(): string
    {
        return '/storage';
    }

    /**
     * Upload file
     */
    public function uploadFile(string $filePath, ?string $bucket = null): array
    {
        $data = [];
        if ($bucket) {
            $data['bucket'] = $bucket;
        }

        return $this->httpClient->uploadFile('/upload', $data, 'file', $filePath)->getData() ?? [];
    }

    /**
     * Download file
     */
    public function downloadFile(string $fileId): array
    {
        return $this->get("/download/{$fileId}");
    }

    /**
     * Delete file
     */
    public function deleteFile(string $fileId): array
    {
        return $this->delete("/files/{$fileId}");
    }

    /**
     * List files
     */
    public function listFiles(?string $bucket = null): array
    {
        $query = [];
        if ($bucket) {
            $query['bucket'] = $bucket;
        }

        return $this->get('/files', $query);
    }

    /**
     * Get file metadata
     */
    public function getFileMetadata(string $fileId): array
    {
        return $this->get("/files/{$fileId}/metadata");
    }
}