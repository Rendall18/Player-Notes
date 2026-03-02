<?php

namespace App\Support;

final class AttachmentViewFormatter
{
    public static function isImageMime(?string $mimeType): bool
    {
        return str_starts_with((string) $mimeType, 'image/');
    }

    public static function extensionLabel(string $fileName): string
    {
        $ext = strtolower(pathinfo($fileName, PATHINFO_EXTENSION));

        return $ext !== '' ? strtoupper($ext) : 'FILE';
    }

    public static function iconFor(string $fileName, ?string $mimeType): string
    {
        $ext = strtolower(pathinfo($fileName, PATHINFO_EXTENSION));

        if (str_starts_with((string) $mimeType, 'audio/')) {
            return 'AUDIO';
        }

        if (str_starts_with((string) $mimeType, 'video/')) {
            return 'VIDEO';
        }

        return match (true) {
            $ext === 'pdf' => 'PDF',
            in_array($ext, ['doc', 'docx'], true) => 'DOC',
            in_array($ext, ['xls', 'xlsx'], true) => 'XLS',
            default => self::extensionLabel($fileName),
        };
    }

    public static function humanSize(mixed $sizeBytes): string
    {
        if (!is_numeric($sizeBytes)) {
            return '';
        }

        $size = (float) $sizeBytes;

        if ($size >= 1048576) {
            return number_format($size / 1048576, 1) . ' MB';
        }

        return number_format($size / 1024, 1) . ' KB';
    }
}

