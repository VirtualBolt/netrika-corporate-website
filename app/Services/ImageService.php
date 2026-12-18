<?php

namespace App\Services;

use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class ImageService
{
    public function storeServiceImage(UploadedFile $file, ?string $oldPath = null): string
    {
        $disk = Storage::disk('public');
        if (! $disk->exists('services')) {
            $disk->makeDirectory('services');
        }

        $filename = 'services/' . Str::uuid() . '.webp';
        $targetPath = $disk->path($filename);

        if (function_exists('imagewebp') && $this->convertWithGd($file->getRealPath(), $targetPath)) {
            $this->delete($oldPath);
            return $filename;
        }

        $stored = $file->store('services', 'public');
        $this->delete($oldPath);

        return $stored;
    }

    public function delete(?string $path): void
    {
        if (! $path || str_starts_with($path, 'images/') || str_starts_with($path, 'http')) {
            return;
        }

        if (Storage::disk('public')->exists($path)) {
            Storage::disk('public')->delete($path);
        }
    }

    private function convertWithGd(string $sourcePath, string $targetPath): bool
    {
        $info = @getimagesize($sourcePath);
        if (! $info) {
            return false;
        }

        $src = match ($info[2]) {
            IMAGETYPE_JPEG => @imagecreatefromjpeg($sourcePath),
            IMAGETYPE_PNG => @imagecreatefrompng($sourcePath),
            IMAGETYPE_WEBP => function_exists('imagecreatefromwebp') ? @imagecreatefromwebp($sourcePath) : false,
            default => false,
        };

        if (! $src) {
            return false;
        }

        $width = imagesx($src);
        $height = imagesy($src);
        $maxWidth = 1000;

        if ($width > $maxWidth) {
            $newWidth = $maxWidth;
            $newHeight = (int) round(($height / $width) * $newWidth);
            $dst = imagecreatetruecolor($newWidth, $newHeight);
            imagealphablending($dst, false);
            imagesavealpha($dst, true);
            imagecopyresampled($dst, $src, 0, 0, 0, 0, $newWidth, $newHeight, $width, $height);
            imagedestroy($src);
            $src = $dst;
        }

        $ok = @imagewebp($src, $targetPath, 82);
        imagedestroy($src);

        return $ok;
    }
}
