<?php

namespace App\Services;

use App\DTOs\CreatePlayerNoteDTO;
use App\DTOs\UpdatePlayerNoteDTO;
use App\Exceptions\PlayerNoteNotFoundException;
use App\Exceptions\UnauthorizedNoteActionException;
use App\Models\PlayerNote;
use App\Models\User;
use App\Repositories\Contracts\MediaRepositoryInterface;
use App\Repositories\Contracts\PlayerNoteRepositoryInterface;
use App\Repositories\Contracts\UserRepositoryInterface;
use Illuminate\Pagination\LengthAwarePaginator;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\Facades\Log;
use Throwable;

class PlayerNoteService
{
    public function __construct(
        private readonly PlayerNoteRepositoryInterface $repository,
        private readonly UserRepositoryInterface $userRepository,
        private readonly MediaRepositoryInterface $mediaRepository,
    ) {
    }

    /**
     * Create a note and optionally attach files in a single atomic operation.
     *
     * @param array<int, mixed> $attachments
     */
    public function createNote(CreatePlayerNoteDTO $dto, array $attachments = []): PlayerNote
    {
        $createdAttachmentArtifacts = $this->emptyAttachmentArtifacts();

        try {
            return DB::transaction(function () use ($dto, $attachments, &$createdAttachmentArtifacts) {
                $user = $this->userRepository->findById($dto->authorId);

                if (!$user || !Gate::forUser($user)->allows('create', PlayerNote::class)) {
                    Log::warning('Unauthorized access to create note', [
                        'player_id' => $dto->playerId,
                        'user_id' => $dto->authorId,
                    ]);
                    throw new UnauthorizedNoteActionException('crear');
                }

                $note = $this->repository->create($dto);

                $createdAttachmentArtifacts = $this->addAttachments(
                    $note,
                    $attachments,
                    $dto->authorId,
                    invalidateCache: false
                );
                $this->clearCache($dto->playerId);

                return $note->fresh(['author', 'category', 'media']) ?? $note;
            });
        } catch (Throwable $e) {
            $this->cleanupAttachmentArtifacts($createdAttachmentArtifacts);
            throw $e;
        }
    }

    public function getNotes(
        int $playerId,
        int $requestingUserId,
        array $filters = [],
        int $perPage = 10,
        int $page = 1
    ): LengthAwarePaginator {
        $user = $this->userRepository->findById($requestingUserId);

        if (!$user || !Gate::forUser($user)->allows('viewAny', PlayerNote::class)) {
            Log::warning('Unauthorized access to read notes list', [
                'player_id' => $playerId,
                'user_id' => $requestingUserId,
            ]);
            throw new UnauthorizedNoteActionException('consultar notas');
        }

        if (!Gate::forUser($user)->allows('viewConfidential', PlayerNote::class)) {
            $filters['exclude_confidential'] = true;
        }

        ksort($filters);

        $filterKey = md5(json_encode($filters));
        $cacheVersion = (int) Cache::get(PlayerNote::getCacheVersionKey($playerId), 1);
        $cacheKey = "player_{$playerId}_notes_v{$cacheVersion}_page_{$page}_{$filterKey}";

        return Cache::remember(
            $cacheKey,
            now()->addMinutes(60),
            fn() => $this->repository->getByPlayer($playerId, $filters, $perPage, $page)
        );
    }

    public function getNoteForEditing(int $noteId, int $requestingUserId): PlayerNote
    {
        $note = $this->repository->findByIdWithMedia($noteId);

        if (!$note) {
            throw new PlayerNoteNotFoundException($noteId);
        }

        $user = $this->userRepository->findById($requestingUserId);

        if (!$user || !Gate::forUser($user)->allows('update', $note)) {
            Log::warning('Unauthorized access to edit note form', [
                'note_id' => $noteId,
                'user_id' => $requestingUserId,
            ]);
            throw new UnauthorizedNoteActionException('editar');
        }

        return $note;
    }

    /**
     * Update a note and process attachment changes atomically.
     *
     * @param array<int, int|string> $attachmentsToDelete
     * @param array<int, mixed> $attachmentsToAdd
     */
    public function updateNote(
        UpdatePlayerNoteDTO $dto,
        int $requestingUserId,
        array $attachmentsToDelete = [],
        array $attachmentsToAdd = []
    ): PlayerNote
    {
        $createdAttachmentArtifacts = $this->emptyAttachmentArtifacts();

        try {
            return DB::transaction(function () use (
                $dto,
                $requestingUserId,
                $attachmentsToDelete,
                $attachmentsToAdd,
                &$createdAttachmentArtifacts
            ) {
                $note = $this->repository->findById($dto->noteId);

                if (!$note) {
                    Log::warning('Attempt to update non-existent note', [
                        'note_id' => $dto->noteId,
                        'user_id' => $requestingUserId,
                    ]);
                    throw new PlayerNoteNotFoundException($dto->noteId);
                }

                $user = $this->userRepository->findById($requestingUserId);

                if (!$user || !Gate::forUser($user)->allows('update', $note)) {
                    Log::warning('Unauthorized access to update note', [
                        'note_id' => $note->id,
                        'user_id' => $requestingUserId,
                    ]);
                    throw new UnauthorizedNoteActionException('editar');
                }

                $updatedNote = $this->repository->update($dto);

                // Add first so a failed upload does not remove previous attachments.
                $createdAttachmentArtifacts = $this->addAttachments(
                    $updatedNote,
                    $attachmentsToAdd,
                    $requestingUserId,
                    invalidateCache: false
                );
                $this->deleteAttachments($updatedNote, $attachmentsToDelete, $requestingUserId, invalidateCache: false);

                $this->clearCache($note->player_id);

                return $updatedNote;
            });
        } catch (Throwable $e) {
            $this->cleanupAttachmentArtifacts($createdAttachmentArtifacts);
            throw $e;
        }
    }

    public function deleteNote(int $noteId, int $requestingUserId): bool
    {
        return DB::transaction(function () use ($noteId, $requestingUserId) {
            $note = $this->repository->findById($noteId);

            if (!$note) {
                Log::warning('Attempt to delete non-existent note', [
                    'note_id' => $noteId,
                    'user_id' => $requestingUserId,
                ]);
                return false;
            }

            $user = $this->userRepository->findById($requestingUserId);

            if (!$user || !Gate::forUser($user)->allows('delete', $note)) {
                Log::warning('Unauthorized access to delete note', [
                    'note_id' => $noteId,
                    'user_id' => $requestingUserId,
                ]);
                throw new UnauthorizedNoteActionException('eliminar');
            }

            // Business rule: on soft-delete, purge related files and media records.
            $attachmentIds = $this->mediaRepository->findAttachmentIdsByNote($note->id, $note::class);

            $this->deleteAttachments($note, $attachmentIds, $requestingUserId, invalidateCache: false);

            $deleted = $this->repository->softDelete($noteId);

            if ($deleted) {
                $this->clearCache($note->player_id);
            }

            return $deleted;
        });
    }

    /**
     * Attach uploaded files to a note in the "adjuntos" collection.
     *
     * @param array<int, mixed> $attachments
     * @return array{media_ids: array<int, int>, paths: array<int, string>}
     */
    private function addAttachments(
        PlayerNote $note,
        array $attachments,
        ?int $causerId = null,
        bool $invalidateCache = true
    ): array
    {
        $artifacts = $this->emptyAttachmentArtifacts();

        if (empty($attachments)) {
            return $artifacts;
        }

        $result = $this->mediaRepository->addAttachmentsToNote($note, $attachments);
        $added = $result['added'];
        $artifacts = $result['artifacts'];

        if (empty($added)) {
            return $artifacts;
        }

        try {
            $activity = activity('player_notes')
                ->performedOn($note)
                ->event('updated')
                ->withProperties([
                    'attachments_added' => $added,
                ]);

            if ($causerId) {
                /** @var User|null $causer */
                $causer = $this->userRepository->findById($causerId);
                if ($causer) {
                    $activity->causedBy($causer);
                }
            }

            $activity->log('Adjuntos agregados');
        } catch (Throwable $e) {
            Log::warning('Failed to log added attachments activity', [
                'note_id' => $note->id,
                'error' => $e->getMessage(),
            ]);
        }

        if ($invalidateCache) {
            $this->clearCache($note->player_id);
        }

        return $artifacts;
    }

    /**
     * Delete note attachments by media IDs, only if they belong to the note.
     *
     * @param array<int, int|string> $mediaIds
     */
    private function deleteAttachments(
        PlayerNote $note,
        array $mediaIds,
        ?int $causerId = null,
        bool $invalidateCache = true
    ): void
    {
        if (empty($mediaIds)) {
            return;
        }
        $deleted = $this->mediaRepository->deleteAttachmentsFromNote($note, $mediaIds);

        if (empty($deleted)) {
            return;
        }

        try {
            $activity = activity('player_notes')
                ->performedOn($note)
                ->event('updated')
                ->withProperties([
                    'attachments_deleted' => $deleted,
                ]);

            if ($causerId) {
                /** @var User|null $causer */
                $causer = $this->userRepository->findById($causerId);
                if ($causer) {
                    $activity->causedBy($causer);
                }
            }

            $activity->log('Adjuntos eliminados');
        } catch (Throwable $e) {
            Log::warning('Failed to log deleted attachments activity', [
                'note_id' => $note->id,
                'error' => $e->getMessage(),
            ]);
        }

        if ($invalidateCache) {
            $this->clearCache($note->player_id);
        }
    }

    private function clearCache(int $playerId): void
    {
        try {
            $versionKey = PlayerNote::getCacheVersionKey($playerId);
            $currentVersion = (int) Cache::get($versionKey, 1);

            Cache::forever($versionKey, $currentVersion + 1);
        } catch (Throwable $e) {
            Log::warning('Failed to bump player note cache version', [
                'player_id' => $playerId,
                'error' => $e->getMessage(),
            ]);
        }
    }

    /**
     * @return array{media_ids: array<int, int>, paths: array<int, string>}
     */
    private function emptyAttachmentArtifacts(): array
    {
        return [
            'media_ids' => [],
            'paths' => [],
        ];
    }

    /**
     * Best-effort cleanup for files/media created before a failed DB transaction.
     *
     * @param array{media_ids?: array<int, int>, paths?: array<int, string>} $artifacts
     */
    private function cleanupAttachmentArtifacts(array $artifacts): void
    {
        $mediaIds = array_values(array_unique(array_map('intval', $artifacts['media_ids'] ?? [])));
        $paths = array_values(array_unique(array_filter($artifacts['paths'] ?? [], fn($path) => is_string($path) && $path !== '')));

        if (!empty($mediaIds)) {
            try {
                $this->mediaRepository->deleteByIds($mediaIds);
            } catch (Throwable $e) {
                Log::warning('Failed to cleanup media records after rollback', [
                    'media_ids' => $mediaIds,
                    'error' => $e->getMessage(),
                ]);
            }
        }

        try {
            $this->mediaRepository->deletePaths($paths);
        } catch (Throwable $e) {
            Log::warning('Failed to cleanup file paths after rollback', [
                'paths' => $paths,
                'error' => $e->getMessage(),
            ]);
        }
    }
}
