<?php

namespace App\Helpers;

use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class ImageCompressor
{
    /**
     * Store an uploaded image to the public disk, automatically compressing to <= $maxBytes (default 500 KB)
     * when the original file exceeds the limit and PHP GD is available.
     */
    public static function storeUnder500Kb(UploadedFile $file, string $directory, int $maxBytes = 512000): string
    {
        if ($file->getSize() <= $maxBytes || !function_exists('imagecreatefromstring')) {
            return $file->store($directory, 'public');
        }

        $raw = @file_get_contents($file->getRealPath());
        $src = $raw !== false ? @imagecreatefromstring($raw) : false;

        if (!$src) {
            return $file->store($directory, 'public');
        }

        $width = imagesx($src);
        $height = imagesy($src);
        $maxDim = 1600;

        if ($width > $maxDim || $height > $maxDim) {
            $scale = min($maxDim / $width, $maxDim / $height);
            $newW = max(1, (int) round($width * $scale));
            $newH = max(1, (int) round($height * $scale));
            $resized = self::resampleCanvas($src, $width, $height, $newW, $newH);
            imagedestroy($src);
            $src = $resized;
            $width = $newW;
            $height = $newH;
        }

        $encoded = self::encodeUnderLimit($src, $width, $height, $maxBytes);
        imagedestroy($src);

        if ($encoded === null) {
            return $file->store($directory, 'public');
        }

        $filename = trim($directory, '/') . '/' . Str::random(40) . '.jpg';
        Storage::disk('public')->put($filename, $encoded);

        return $filename;
    }

    private static function resampleCanvas($src, int $srcW, int $srcH, int $dstW, int $dstH)
    {
        $dst = imagecreatetruecolor($dstW, $dstH);
        $white = imagecolorallocate($dst, 255, 255, 255);
        imagefill($dst, 0, 0, $white);
        imagecopyresampled($dst, $src, 0, 0, 0, 0, $dstW, $dstH, $srcW, $srcH);
        return $dst;
    }

    private static function encodeUnderLimit($img, int $width, int $height, int $maxBytes): ?string
    {
        $current = $img;
        $curW = $width;
        $curH = $height;

        for ($dimStep = 0; $dimStep < 4; $dimStep++) {
            foreach ([82, 70, 58, 46, 35] as $quality) {
                ob_start();
                imagejpeg($current, null, $quality);
                $data = ob_get_clean();

                if ($data !== false && strlen($data) <= $maxBytes) {
                    if ($current !== $img) {
                        imagedestroy($current);
                    }
                    return $data;
                }
            }

            $nextW = max(320, (int) round($curW * 0.78));
            $nextH = max(320, (int) round($curH * 0.78));
            $scaled = self::resampleCanvas($current, $curW, $curH, $nextW, $nextH);
            if ($current !== $img) {
                imagedestroy($current);
            }
            $current = $scaled;
            $curW = $nextW;
            $curH = $nextH;
        }

        if ($current !== $img) {
            imagedestroy($current);
        }
        return null;
    }
}
