<?php

namespace App\Services;

use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\ValidationException;

class ImageUploadService
{
    public function storeImage(UploadedFile $file, string $directory, string $disk = 'local', int $maxDimension = 1600, int $quality = 82, string $field = 'file'): string
    {
        $mime = strtolower((string) $file->getMimeType());
        $extension = strtolower((string) $file->getClientOriginalExtension());

        if (in_array($mime, ['image/heic', 'image/heif'], true) || in_array($extension, ['heic', 'heif'], true)) {
            throw ValidationException::withMessages([
                $field => 'Format HEIC/HEIF belum didukung server. Mohon gunakan JPG/PNG (iPhone: Settings > Camera > Formats > Most Compatible) atau simpan sebagai PDF.',
            ]);
        }

        if (! extension_loaded('gd')) {
            return $file->store($directory, $disk);
        }

        $realPath = $file->getRealPath();
        $source = $this->createImage($realPath, $mime, $extension);
        if (! $source) {
            return $file->store($directory, $disk);
        }

        $source = $this->fixExifOrientation($source, $realPath, $mime, $extension);

        $width = imagesx($source);
        $height = imagesy($source);
        $target = $source;

        $longest = max($width, $height);
        if ($longest > $maxDimension) {
            $scale = $maxDimension / $longest;
            $newWidth = max(1, (int) round($width * $scale));
            $newHeight = max(1, (int) round($height * $scale));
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

    private function fixExifOrientation($image, string $path, string $mime, string $extension)
    {
        if (! function_exists('exif_read_data') || ! function_exists('imagerotate')) {
            return $image;
        }

        if (! in_array($mime, ['image/jpeg', 'image/jpg'], true) && ! in_array($extension, ['jpg', 'jpeg'], true)) {
            return $image;
        }

        $exif = @exif_read_data($path);
        $orientation = is_array($exif) ? ($exif['Orientation'] ?? null) : null;

        $angle = match ($orientation) {
            3 => 180,
            6 => -90,
            8 => 90,
            default => null,
        };

        if ($angle === null) {
            return $image;
        }

        $rotated = @imagerotate($image, $angle, 0);
        if ($rotated !== false && $rotated !== $image) {
            imagedestroy($image);

            return $rotated;
        }

        return $image;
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
