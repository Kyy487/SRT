<?php

namespace App\Support;

use Illuminate\Support\Facades\Crypt;

class IdentityNumber
{
    public static function normalize(?string $value): ?string
    {
        if ($value === null) {
            return null;
        }

        $normalized = preg_replace('/\D+/', '', $value);

        return $normalized !== '' ? $normalized : null;
    }

    public static function hash(?string $value, bool $strict = false): ?string
    {
        $normalized = self::normalize($value);

        if ($normalized === null) {
            return null;
        }

        if ($strict && strlen($normalized) !== 16) {
            return null;
        }

        return hash_hmac('sha256', $normalized, self::hashKey());
    }

    public static function encrypt(?string $value): ?string
    {
        $normalized = self::normalize($value);

        if ($normalized === null) {
            return null;
        }

        return Crypt::encryptString($normalized);
    }

    public static function decrypt(?string $value): ?string
    {
        if ($value === null || $value === '') {
            return null;
        }

        try {
            return self::normalize(Crypt::decryptString($value));
        } catch (\Throwable) {
            return null;
        }
    }

    public static function last4(?string $value): ?string
    {
        $normalized = self::normalize($value);

        if ($normalized === null) {
            return null;
        }

        return substr($normalized, -4);
    }

    public static function mask(?string $value): ?string
    {
        $normalized = self::normalize($value);

        if ($normalized === null) {
            return null;
        }

        $visible = self::last4($normalized);

        return str_repeat('*', max(strlen($normalized) - 4, 0)).$visible;
    }

    private static function hashKey(): string
    {
        $key = (string) (config('srt.identity_hash_key') ?: config('app.key'));

        if (str_starts_with($key, 'base64:')) {
            $decoded = base64_decode(substr($key, 7), true);
            if ($decoded !== false) {
                $key = $decoded;
            }
        }

        return $key;
    }
}
