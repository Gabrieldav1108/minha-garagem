<?php

namespace App\Services;

use Illuminate\Filesystem\FilesystemAdapter;
use Illuminate\Support\Facades\Storage;

class R2Service
{
    public const string DISK = 'r2';

    public const int UPLOAD_URL_MINUTES = 10;

    public const int VIEW_URL_MINUTES = 5;

    public function uploadUrl(string $path, string $contentType): string
    {
        return $this->disk()->temporaryUploadUrl(
            $path,
            now()->plus(minutes: self::UPLOAD_URL_MINUTES),
            ['ContentType' => $contentType],
        )['url'];
    }

    public function viewUrl(string $path, string $contentType): string
    {
        return $this->disk()->temporaryUrl(
            $path,
            now()->plus(minutes: self::VIEW_URL_MINUTES),
            ['ResponseContentType' => $contentType],
        );
    }

    public function exists(string $path): bool
    {
        return $this->disk()->exists($path);
    }

    public function size(string $path): int
    {
        return $this->disk()->size($path);
    }

    public function delete(string $path): void
    {
        $this->disk()->delete($path);
    }

    private function disk(): FilesystemAdapter
    {
        return Storage::disk(self::DISK);
    }
}
