<?php

namespace App\DTOs;

final class CreatePlayerNoteDTO
{
    public function __construct(
        public readonly int $playerId,
        public readonly int $authorId,
        public readonly string $content,
        public readonly string $priority,
        public readonly string $authorIp,
        public readonly bool $isConfidential = false,
        public readonly ?int $categoryId = null,
    ) {
    }

    // Factory method: builds the DTO from the request/livewire
    public static function fromArray(array $data, int $authorId, string $authorIp): self
    {
        return new self(
            playerId: $data['player_id'],
            authorId: $authorId,
            content: $data['content'],
            priority: $data['priority'] ?? 'normal',
            authorIp: $authorIp,
            isConfidential: $data['is_confidential'] ?? false,
            categoryId: $data['category_id'] ?? null,
        );
    }
}