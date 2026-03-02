<?php

namespace App\Repositories\Contracts;

use App\Models\PlayerNote;
use Spatie\MediaLibrary\MediaCollections\Models\Media;

interface MediaRepositoryInterface
{
    /**
     * @return array<int, int>
     */
    public function findAttachmentIdsByNote(int $noteId, string $noteClass): array;

    /**
     * @param array<int, mixed> $attachments
     * @return array{
     *     added: array<int, array{id: int, name: string, file_name: string, mime_type: string|null, size: int|null}>,
     *     artifacts: array{media_ids: array<int, int>, paths: array<int, string>}
     * }
     */
    public function addAttachmentsToNote(PlayerNote $note, array $attachments): array;

    /**
     * @param array<int, int|string> $mediaIds
     * @return array<int, array{id: int, name: string, file_name: string, mime_type: string|null, size: int|null}>
     */
    public function deleteAttachmentsFromNote(PlayerNote $note, array $mediaIds): array;

    /**
     * @param array<int, int|string> $mediaIds
     */
    public function deleteByIds(array $mediaIds): void;

    /**
     * @param array<int, string> $paths
     */
    public function deletePaths(array $paths): void;

    public function isNoteAttachment(Media $media, string $noteClass, string $collection = 'adjuntos'): bool;

    public function resolveExistingPath(Media $media, ?string $conversion): ?string;
}

