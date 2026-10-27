<?php

namespace App\Services;

use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use InvalidArgumentException;

class ImageProcessor
{
    /**
     * Process, resize, strip metadata and convert image to WebP format.
     */
    public function processAndStore(
        UploadedFile $file,
        string $directory = 'articles',
        int $maxWidth = 1600,
        int $quality = 82
    ): string {
        $realPath = $file->getRealPath();

        // 1. Validate real image using getimagesize (magic bytes check)
        $imageInfo = @getimagesize($realPath);
        if ($imageInfo === false) {
            throw new InvalidArgumentException('Berkas yang diunggah bukan berkas gambar yang sah.');
        }

        $width = $imageInfo[0];
        $height = $imageInfo[1];
        $mime = $imageInfo['mime'];

        // If GD extension is not installed, store original image directly
        if (! extension_loaded('gd') || ! function_exists('imagecreatetruecolor')) {
            $ext = match ($mime) {
                'image/jpeg' => 'jpg',
                'image/png' => 'png',
                'image/webp' => 'webp',
                default => throw new InvalidArgumentException('Format gambar harus JPG, PNG, atau WebP.'),
            };
            $filename = Str::random(32).'.'.$ext;
            $relativePath = trim($directory, '/').'/'.$filename;
            Storage::disk('public')->put($relativePath, file_get_contents($realPath));

            return $relativePath;
        }

        // 2. Load image into GD resource
        $sourceImage = match ($mime) {
            'image/jpeg' => @imagecreatefromjpeg($realPath),
            'image/png' => @imagecreatefrompng($realPath),
            'image/webp' => @imagecreatefromwebp($realPath),
            default => throw new InvalidArgumentException('Format gambar harus JPG, PNG, atau WebP.'),
        };

        if (! $sourceImage) {
            throw new InvalidArgumentException('Gagal memproses berkas gambar.');
        }

        // 3. Calculate target dimensions if larger than maxWidth
        $targetWidth = $width;
        $targetHeight = $height;

        if ($width > $maxWidth) {
            $targetWidth = $maxWidth;
            $targetHeight = (int) round(($height / $width) * $maxWidth);
        }

        // 4. Create new truecolor image (strips EXIF automatically)
        $targetImage = imagecreatetruecolor($targetWidth, $targetHeight);

        // Preserve alpha transparency for PNG/WebP
        imagealphablending($targetImage, false);
        imagesavealpha($targetImage, true);

        // Resize with resampling
        imagecopyresampled(
            $targetImage,
            $sourceImage,
            0, 0, 0, 0,
            $targetWidth,
            $targetHeight,
            $width,
            $height
        );

        // 5. Save as WebP to temporary path
        $tempPath = tempnam(sys_get_temp_dir(), 'chitra_img_').'.webp';
        imagewebp($targetImage, $tempPath, $quality);

        // Free memory
        imagedestroy($sourceImage);
        imagedestroy($targetImage);

        // 6. Store to public disk
        $filename = Str::random(32).'.webp';
        $relativePath = trim($directory, '/').'/'.$filename;

        Storage::disk('public')->put($relativePath, file_get_contents($tempPath));
        @unlink($tempPath);

        return $relativePath;
    }
}
