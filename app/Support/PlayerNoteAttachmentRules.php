<?php

namespace App\Support;

final class PlayerNoteAttachmentRules
{
    public const MAX_FILES = 5;
    public const MAX_FILE_SIZE_KB = 10240;

    /**
     * @var array<int, string>
     */
    private const EXTENSIONS = [
        'jpg',
        'jpeg',
        'png',
        'webp',
        'gif',
        'pdf',
        'doc',
        'docx',
        'xls',
        'xlsx',
        'mp3',
        'wav',
        'ogg',
        'mp4',
        'mov',
    ];

    /**
     * @return array<string, array<int, string>>
     */
    public static function uploadRules(string $field): array
    {
        return [
            $field => ['nullable', 'array', 'max:' . self::MAX_FILES],
            $field . '.*' => [
                'file',
                'max:' . self::MAX_FILE_SIZE_KB,
                'mimes:' . implode(',', self::EXTENSIONS),
            ],
        ];
    }

    /**
     * @return array<string, array<int, string>>
     */
    public static function deleteSelectionRules(string $field = 'attachmentsToDelete'): array
    {
        return [
            $field => ['nullable', 'array'],
            $field . '.*' => ['integer'],
        ];
    }

    /**
     * @return array<string, string>
     */
    public static function uploadMessages(string $field, string $context = 'creación'): array
    {
        return [
            $field . '.max' => "Solo puedes subir hasta " . self::MAX_FILES . " archivos por {$context}.",
            $field . '.*.max' => 'Cada archivo puede pesar hasta 10 MB.',
            $field . '.*.mimes' => 'Uno o más archivos tienen un formato no permitido.',
        ];
    }

    public static function acceptAttribute(): string
    {
        return implode(',', array_map(static fn(string $ext) => '.' . $ext, self::EXTENSIONS));
    }

    public static function allowedTypesLabel(): string
    {
        return strtoupper(implode(', ', self::EXTENSIONS));
    }
}

