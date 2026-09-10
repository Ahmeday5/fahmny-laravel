<?php

declare(strict_types=1);

namespace App\Shared\Services;

use Illuminate\Contracts\Filesystem\Filesystem;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;

/**
 * Centralizes every raw filesystem operation the project performs.
 *
 * Any module that needs to read, write, move, copy, or delete a file talks
 * to this service instead of calling the `Storage` facade directly. That
 * keeps disk selection, path handling, and existence checks in one place,
 * so a future change (e.g. adding an audit log on delete) doesn't require
 * hunting down every `Storage::disk(...)` call across every module.
 *
 * This class only handles files that already exist as a path/stream — the
 * concerns of accepting an `UploadedFile` from a request and deciding
 * public/private visibility belong to `UploadService`, which uses this
 * service underneath.
 */
class FileService
{
    /**
     * Store raw file contents (or an UploadedFile) on the given disk.
     */
    public function put(string $disk, string $path, UploadedFile|string $contents): string
    {
        $stored = $contents instanceof UploadedFile
            ? $this->disk($disk)->putFileAs(
                dirname($path),
                $contents,
                basename($path),
            )
            : $this->disk($disk)->put($path, $contents);

        if ($stored === false) {
            throw new \RuntimeException("Failed to store file at [{$path}] on disk [{$disk}].");
        }

        return is_string($stored) ? $stored : $path;
    }

    public function exists(string $disk, string $path): bool
    {
        return $this->disk($disk)->exists($path);
    }

    public function get(string $disk, string $path): string
    {
        return $this->disk($disk)->get($path);
    }

    public function delete(string $disk, string $path): bool
    {
        return $this->disk($disk)->delete($path);
    }

    public function copy(string $disk, string $from, string $to): bool
    {
        return $this->disk($disk)->copy($from, $to);
    }

    public function move(string $disk, string $from, string $to): bool
    {
        return $this->disk($disk)->move($from, $to);
    }

    public function size(string $disk, string $path): int
    {
        return $this->disk($disk)->size($path);
    }

    public function url(string $disk, string $path): string
    {
        return $this->disk($disk)->url($path);
    }

    protected function disk(string $disk): Filesystem
    {
        return Storage::disk($disk);
    }
}
