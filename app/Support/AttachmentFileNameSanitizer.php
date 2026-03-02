<?php

namespace App\Support;

use Illuminate\Support\Str;

final class AttachmentFileNameSanitizer
{
    public static function sanitizeOriginalName(string $rawName): string
    {
        return self::cleanRawName($rawName);
    }

    public static function sanitizeStorageName(string $rawName, ?string $fallbackExtension = null): string
    {
        $cleanName = self::cleanRawName($rawName);

        $baseName = (string) pathinfo($cleanName, PATHINFO_FILENAME);
        $extension = self::normalizeExtension((string) pathinfo($cleanName, PATHINFO_EXTENSION));

        if ($extension === '' && $fallbackExtension !== null) {
            $extension = self::normalizeExtension($fallbackExtension);
        }

        $asciiBase = Str::ascii($baseName);
        $asciiBase = preg_replace('/[^A-Za-z0-9._-]+/', '-', $asciiBase) ?? '';
        $asciiBase = trim($asciiBase, '-_.');

        if ($asciiBase === '') {
            $asciiBase = 'archivo';
        }

        $asciiBase = substr($asciiBase, 0, 120);

        return $extension !== '' ? "{$asciiBase}.{$extension}" : $asciiBase;
    }

    public static function sanitizeDownloadName(string $rawName, ?string $preferredExtension = null): string
    {
        $cleanName = self::cleanRawName($rawName);
        $currentExtension = self::normalizeExtension((string) pathinfo($cleanName, PATHINFO_EXTENSION));
        $preferred = self::normalizeExtension((string) $preferredExtension);

        if ($currentExtension === '' && $preferred !== '') {
            $cleanName .= ".{$preferred}";
        }

        return mb_substr($cleanName, 0, 180, 'UTF-8');
    }

    public static function asciiFallback(string $fileName): string
    {
        $cleanName = self::cleanRawName($fileName);
        $baseName = (string) pathinfo($cleanName, PATHINFO_FILENAME);
        $extension = self::normalizeExtension((string) pathinfo($cleanName, PATHINFO_EXTENSION));

        $asciiBase = Str::ascii($baseName);
        $asciiBase = preg_replace('/[^A-Za-z0-9._-]+/', '-', $asciiBase) ?? '';
        $asciiBase = trim($asciiBase, '-_.');

        if ($asciiBase === '') {
            $asciiBase = 'archivo';
        }

        $asciiBase = substr($asciiBase, 0, 120);

        return $extension !== '' ? "{$asciiBase}.{$extension}" : $asciiBase;
    }

    private static function cleanRawName(string $rawName): string
    {
        $name = str_replace('\\', '/', $rawName);
        $name = basename($name);
        $name = preg_replace('/[\x00-\x1F\x7F]+/u', ' ', $name) ?? '';
        $name = preg_replace('/\s+/u', ' ', $name) ?? '';
        $name = trim($name);

        if ($name === '') {
            return 'archivo';
        }

        return mb_substr($name, 0, 180, 'UTF-8');
    }

    private static function normalizeExtension(string $extension): string
    {
        $normalized = strtolower(trim($extension));
        $normalized = preg_replace('/[^a-z0-9]+/', '', $normalized) ?? '';

        return substr($normalized, 0, 12);
    }
}
