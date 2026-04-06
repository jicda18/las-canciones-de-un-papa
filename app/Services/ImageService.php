<?php

namespace App\Services;

use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;

class ImageService
{
    /**
     * Optimize an uploaded image and store it as JPEG on the public disk.
     * Returns the stored relative path on success, or null on failure.
     */
    public static function processAndStoreUpload(UploadedFile $file, string $directory): ?string
    {
        $realPath = $file->getRealPath();
        if (! $realPath || ! file_exists($realPath)) {
            return null;
        }

        $contents = file_get_contents($realPath);
        if ($contents === false) {
            return null;
        }

        $src = @imagecreatefromstring($contents);
        if (! $src) {
            return null;
        }

        $width = imagesx($src);
        $height = imagesy($src);

        // Resize if any dimension > 2000px (keeps aspect ratio)
        $max = 2000;
        $ratio = 1.0;
        if ($width > $max || $height > $max) {
            $ratio = min($max / $width, $max / $height);
        }

        $newW = (int) max(1, round($width * $ratio));
        $newH = (int) max(1, round($height * $ratio));

        $dst = imagecreatetruecolor($newW, $newH);

        // Fill white background to avoid black for transparent images
        $white = imagecolorallocate($dst, 255, 255, 255);
        imagefill($dst, 0, 0, $white);

        imagecopyresampled($dst, $src, 0, 0, 0, 0, $newW, $newH, $width, $height);

        // Encode to JPEG with reasonable quality
        ob_start();
        imagejpeg($dst, null, 50);
        $jpeg = ob_get_clean();

        // unset($src);
        // unset($dst);

        if ($jpeg === false) {
            return null;
        }

        $safeName = pathinfo($file->getClientOriginalName() ?? 'image', PATHINFO_FILENAME);
        $safeName = preg_replace('/[^A-Za-z0-9_-]/', '-', $safeName);
        $filename = sprintf('%s/%s-%s.jpg', trim($directory, '/'), $safeName, uniqid());

        Storage::disk('public')->put($filename, $jpeg);

        return $filename;
    }
}
