<?php

namespace App\DTOs;

final class UpdatePlayerNoteDTO
{
    public function __construct(
        public readonly int     $noteId,
        public readonly string  $content,
        public readonly string  $priority,
        public readonly ?int    $categoryId     = null,
        public readonly bool    $isConfidential = false,
    ) {}

    public static function fromArray(array $data): self
    {
        return new self(
            noteId:         $data['note_id'],
            content:        $data['content'],
            priority:       $data['priority'] ?? 'normal',
            categoryId:     $data['category_id'] ?? null,
            isConfidential: $data['is_confidential'] ?? false,
        );
    }
}