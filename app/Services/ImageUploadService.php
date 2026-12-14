<?php

namespace App\Services;

use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\ValidationException;

class ImageUploadService
{
    public function storeImage(UploadedFile $file, string $directory, string $disk = 'local', int $maxWidth = 1600, int $quality = 82, string $field = 'file'): string
    {
        $mime = strtolower((string) $file->getMimeType());
        $extension = strtolower((string) $file->getClientOriginalExtension());

        if (in_array($mime, ['image/heic', 'image/heif'], true) || in_array($extension, ['heic', 'heif'], true)) {
            throw ValidationException::withMessages([
                $field => 'Format HEIC/HEIF belum didukung server. Mohon gunakan JPG/PNG (iPhone: Settings > Camera > Formats > Most Compatible) atau simpan sebagai PDF.',
            ]);
        }

        $source = $this->createImage($file->getRealPath(), $mime, $extension);
        if (! $source) {
            return $file->store($directory, $disk);
        }

        $width = imagesx($source);
        $height = imagesy($source);
        $target = $source;

        if ($width > $maxWidth) {
            $newWidth = $maxWidth;
            $newHeight = (int) round(($height / $width) * $newWidth);
            $resized = imagecreatetruecolor($newWidth, $newHeight);
            imagecopyresampled($resized, $source, 0, 0, 0, 0, $newWidth, $newHeight, $width, $height);
            if ($resized !== $source) {
                imagedestroy($source);
            }
            $target = $resized;
        }

        $path = trim($directory, '/').'/'.uniqid('', true).'.jpg';
        $tmp = tempnam(sys_get_temp_dir(), 'srtimg');
        $tmpJpg = $tmp.'.jpg';
        @rename($tmp, $tmpJpg);

        $saved = imagejpeg($target, $tmpJpg, $quality);
        imagedestroy($target);

        if (! $saved || ! is_file($tmpJpg)) {
            @unlink($tmpJpg);

            return $file->store($directory, $disk);
        }

        $stream = fopen($tmpJpg, 'r');
        Storage::disk($disk)->put($path, $stream);
        if (is_resource($stream)) {
            fclose($stream);
        }
        @unlink($tmpJpg);

        return $path;
    }

    public function storeImageOrFile(UploadedFile $file, string $directory, string $disk = 'local', string $field = 'file'): string
    {
        $mime = strtolower((string) $file->getMimeType());
        $extension = strtolower((string) $file->getClientOriginalExtension());
        $isImage = str_starts_with($mime, 'image/') || in_array($extension, ['jpg', 'jpeg', 'png', 'webp', 'heic', 'heif'], true);

        if ($isImage) {
            return $this->storeImage($file, $directory, $disk, 1600, 82, $field);
        }

        return $file->store($directory, $disk);
    }

    private function createImage(string $path, string $mime, string $extension)
    {
        return match (true) {
            $mime === 'image/jpeg' || $extension === 'jpg' || $extension === 'jpeg' => @imagecreatefromjpeg($path),
            $mime === 'image/png' || $extension === 'png' => $this->createFromPng($path),
            $mime === 'image/webp' || $extension === 'webp' => function_exists('imagecreatefromwebp') ? @imagecreatefromwebp($path) : null,
            default => @imagecreatefromstring((string) @file_get_contents($path)),
        };
    }

    private function createFromPng(string $path)
    {
        $image = @imagecreatefrompng($path);
        if (! $image) {
            return null;
        }

        $width = imagesx($image);
        $height = imagesy($image);
        $canvas = imagecreatetruecolor($width, $height);
        $white = imagecolorallocate($canvas, 255, 255, 255);
        imagefill($canvas, 0, 0, $white);
        imagecopy($canvas, $image, 0, 0, 0, 0, $width, $height);
        imagedestroy($image);

        return $canvas;
    }
}
