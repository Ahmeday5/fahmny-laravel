<?php

declare(strict_types=1);

namespace App\Shared\Services;

use Illuminate\Http\UploadedFile;

/**
 * Entry point for image-specific concerns, kept separate from the generic
 * `UploadService` so that future image processing (resize, thumbnail,
 * WebP conversion) has a single home instead of being bolted onto every
 * module that happens to accept an image.
 *
 * Deliberately not implemented yet: this project has no image-processing
 * package installed (no Intervention Image, no explicit GD/Imagick
 * wrapper), per this step's instructions. `isImage()`/`mimeType()` are
 * real, working checks a module can rely on today; `resize()`,
 * `thumbnail()`, and `toWebp()` are the documented extension points a
 * future step fills in — they intentionally throw rather than pretending
 * to do something they don't.
 */
class ImageService
{
    /**
     * MIME types this service considers a processable image.
     *
     * @var array<int, string>
     */
    protected array $supportedMimeTypes = [
        'image/jpeg',
        'image/png',
        'image/webp',
        'image/gif',
    ];

    public function isImage(UploadedFile $file): bool
    {
        return in_array($this->mimeType($file), $this->supportedMimeTypes, true);
    }

    public function mimeType(UploadedFile $file): string
    {
        return $file->getMimeType() ?? $file->getClientMimeType();
    }

    /**
     * Resize an image to the given dimensions.
     *
     * Not implemented yet — reserved for when an image processing
     * package (e.g. Intervention Image) is introduced.
     */
    public function resize(UploadedFile $file, int $width, int $height): never
    {
        throw new \RuntimeException('Image resizing is not implemented yet.');
    }

    /**
     * Generate a thumbnail-sized version of an image.
     *
     * Not implemented yet — reserved for when an image processing
     * package is introduced.
     */
    public function thumbnail(UploadedFile $file, int $size = 200): never
    {
        throw new \RuntimeException('Thumbnail generation is not implemented yet.');
    }

    /**
     * Convert an image to WebP format.
     *
     * Not implemented yet — reserved for when an image processing
     * package is introduced.
     */
    public function toWebp(UploadedFile $file): never
    {
        throw new \RuntimeException('WebP conversion is not implemented yet.');
    }
}
