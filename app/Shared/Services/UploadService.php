<?php

declare(strict_types=1);

namespace App\Shared\Services;

use Illuminate\Http\UploadedFile;
use Illuminate\Support\Str;

/**
 * Handles accepting an uploaded file from a request and storing it under
 * a generated, collision-safe name — on either the `public` or `local`
 * (private) disk.
 *
 * "Public" means served directly via `storage:link` (e.g. avatars, product
 * images). "Private" means the `local` disk, never web-accessible except
 * through an authorized, application-controlled route (e.g. invoices,
 * KYC documents). A module decides which one fits by calling
 * `toPublic()`/`toPrivate()` — this service never guesses.
 */
class UploadService
{
    public function __construct(
        protected FileService $files,
    ) {}

    /**
     * Store an uploaded file on the public disk, under an optional
     * subdirectory, and return its stored path.
     */
    public function toPublic(UploadedFile $file, string $directory = ''): string
    {
        return $this->store($file, 'public', $directory);
    }

    /**
     * Store an uploaded file on the private (local) disk, under an
     * optional subdirectory, and return its stored path.
     */
    public function toPrivate(UploadedFile $file, string $directory = ''): string
    {
        return $this->store($file, 'local', $directory);
    }

    /**
     * Delete a previously uploaded file from the given disk.
     */
    public function delete(string $disk, string $path): bool
    {
        return $this->files->delete($disk, $path);
    }

    protected function store(UploadedFile $file, string $disk, string $directory): string
    {
        $filename = $this->generateFilename($file);
        $path = trim($directory.'/'.$filename, '/');

        return $this->files->put($disk, $path, $file);
    }

    /**
     * Generate a collision-safe filename that preserves the original
     * extension, without trusting the client-supplied original name.
     */
    protected function generateFilename(UploadedFile $file): string
    {
        $extension = $file->getClientOriginalExtension() ?: $file->extension();

        return Str::uuid()->toString().($extension ? '.'.$extension : '');
    }
}
