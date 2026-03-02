<?php

namespace App\Repositories;

use App\Models\PlayerNote;
use App\Repositories\Contracts\MediaRepositoryInterface;
use App\Support\AttachmentFileNameSanitizer;
use Spatie\MediaLibrary\MediaCollections\Models\Media;
use Throwable;

class MediaRepository implements MediaRepositoryInterface
{
    public function findAttachmentIdsByNote(int $noteId, string $noteClass): array
    {
        return Media::query()
            ->where('model_type', $noteClass)
            ->where('model_id', $noteId)
            ->where('collection_name', 'adjuntos')
            ->pluck('id')
            ->map(fn($id) => (int) $id)
            ->all();
    }

    public function addAttachmentsToNote(PlayerNote $note, array $attachments): array
    {
        $added = [];
        $artifacts = [
            'media_ids' => [],
            'paths' => [],
        ];
        $createdMedia = [];

        try {
            foreach ($attachments as $attachment) {
                if (!is_object($attachment) || !method_exists($attachment, 'getRealPath')) {
                    continue;
                }

                $realPath = (string) $attachment->getRealPath();
                if ($realPath === '' || !is_file($realPath)) {
                    continue;
                }

                $rawOriginalName = method_exists($attachment, 'getClientOriginalName')
                    ? (string) $attachment->getClientOriginalName()
                    : 'archivo';

                $guessedExtension = method_exists($attachment, 'guessExtension')
                    ? (string) $attachment->guessExtension()
                    : null;

                $safeOriginalName = AttachmentFileNameSanitizer::sanitizeOriginalName($rawOriginalName);
                $safeStorageName = AttachmentFileNameSanitizer::sanitizeStorageName($rawOriginalName, $guessedExtension);

                $media = $note->addMedia($realPath)
                    ->usingName($safeOriginalName)
                    ->usingFileName($safeStorageName)
                    ->toMediaCollection('adjuntos');

                $createdMedia[] = $media;
                $artifacts['media_ids'][] = (int) $media->id;

                $path = (string) $media->getPath();
                if ($path !== '') {
                    $artifacts['paths'][] = $path;
                }

                $added[] = $this->toAuditPayload($media);
            }
        } catch (Throwable $e) {
            foreach ($createdMedia as $media) {
                try {
                    $media->delete();
                } catch (Throwable) {
                    // Best-effort cleanup.
                }
            }

            throw $e;
        }

        return [
            'added' => $added,
            'artifacts' => $artifacts,
        ];
    }

    public function deleteAttachmentsFromNote(PlayerNote $note, array $mediaIds): array
    {
        $ids = array_values(array_unique(array_map('intval', $mediaIds)));
        if (empty($ids)) {
            return [];
        }

        $toDelete = Media::query()
            ->where('model_type', $note::class)
            ->where('model_id', $note->id)
            ->where('collection_name', 'adjuntos')
            ->whereIn('id', $ids)
            ->get();

        if ($toDelete->isEmpty()) {
            return [];
        }

        $deleted = $toDelete
            ->map(fn(Media $media) => $this->toAuditPayload($media))
            ->values()
            ->all();

        $toDelete->each->delete();

        return $deleted;
    }

    public function deleteByIds(array $mediaIds): void
    {
        $ids = array_values(array_unique(array_map('intval', $mediaIds)));
        if (empty($ids)) {
            return;
        }

        Media::query()
            ->whereIn('id', $ids)
            ->get()
            ->each
            ->delete();
    }

    public function deletePaths(array $paths): void
    {
        $paths = array_values(array_unique(array_filter($paths, fn($path) => is_string($path) && $path !== '')));

        foreach ($paths as $path) {
            if (!is_file($path)) {
                continue;
            }

            @unlink($path);
        }
    }

    public function isNoteAttachment(Media $media, string $noteClass, string $collection = 'adjuntos'): bool
    {
        return $media->model_type === $noteClass && $media->collection_name === $collection;
    }

    public function resolveExistingPath(Media $media, ?string $conversion): ?string
    {
        $requestedConversion = trim((string) $conversion);

        try {
            $path = $requestedConversion !== ''
                ? $media->getPath($requestedConversion)
                : $media->getPath();
        } catch (Throwable) {
            $path = $media->getPath();
        }

        if (!$path || !is_file($path)) {
            $path = $media->getPath();
        }

        if (!$path || !is_file($path)) {
            return null;
        }

        return $path;
    }

    /**
     * @return array{id: int, name: string, file_name: string, mime_type: string|null, size: int|null}
     */
    private function toAuditPayload(Media $media): array
    {
        return [
            'id' => (int) $media->id,
            'name' => (string) $media->name,
            'file_name' => (string) $media->file_name,
            'mime_type' => $media->mime_type,
            'size' => $media->size !== null ? (int) $media->size : null,
        ];
    }
}
