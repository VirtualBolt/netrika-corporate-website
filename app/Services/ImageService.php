<?php

namespace App\Services;

use App\Models\UploadedImage;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class ImageService
{
    public function storeServiceImage(UploadedFile $file, ?string $oldPath = null): string
    {
        return $this->storeImage($file, 'services', $oldPath, 1000);
    }

    public function storeImage(UploadedFile $file, string $folder = 'homepage', ?string $oldPath = null, int $maxWidth = 1400): string
    {
        $folder = trim($folder, '/');
        $bytes = null;
        $mime = 'image/webp';
        $ext = 'webp';

        if (function_exists('imagewebp')) {
            $tmpTarget = tempnam(sys_get_temp_dir(), 'ntk_');
            if ($tmpTarget && $this->convertWithGd($file->getRealPath(), $tmpTarget, $maxWidth)) {
                $bytes = @file_get_contents($tmpTarget) ?: null;
                @unlink($tmpTarget);
            } elseif ($tmpTarget) {
                @unlink($tmpTarget);
            }
        }

        if ($bytes === null) {
            $bytes = file_get_contents($file->getRealPath());
            $mime = $file->getMimeType() ?: 'image/jpeg';
            $ext = strtolower($file->getClientOriginalExtension() ?: 'jpg');
        }

        $filename = $folder . '/' . Str::uuid() . '.' . $ext;

        // 1. Persist permanently in MySQL (works on Vercel read-only filesystem & everywhere)
        UploadedImage::updateOrCreate(
            ['path' => $filename],
            [
                'mime' => $mime,
                'data' => base64_encode($bytes),
            ]
        );

        // 2. Also cache on local public disk when writable (e.g., localhost / Render / Railway)
        try {
            $disk = Storage::disk('public');
            if (! $disk->exists($folder)) {
                $disk->makeDirectory($folder);
            }
            $disk->put($filename, $bytes);
        } catch (\Throwable) {
            // Read-only serverless filesystem (Vercel) — served from uploaded_images table instead
        }

        $this->delete($oldPath);

        return $filename;
    }

    public function delete(?string $path): void
    {
        if (! $path || str_starts_with($path, 'images/') || str_starts_with($path, 'http')) {
            return;
        }

        try {
            UploadedImage::where('path', ltrim($path, '/'))->delete();
        } catch (\Throwable) {
            // Ignore if table unavailable
        }

        try {
            if (Storage::disk('public')->exists($path)) {
                Storage::disk('public')->delete($path);
            }
        } catch (\Throwable) {
            // Read-only filesystem
        }
    }

    private function convertWithGd(string $sourcePath, string $targetPath, int $maxWidth = 1400): bool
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

        $ok = @imagewebp($src, $targetPath, 78);
        imagedestroy($src);

        return $ok;
    }
}
