<?php

namespace App\Services;

use App\Exceptions\PlayerNoteMediaNotFoundException;
use App\Exceptions\PlayerNoteNotFoundException;
use App\Exceptions\UnauthorizedNoteActionException;
use App\Models\PlayerNote;
use App\Repositories\Contracts\MediaRepositoryInterface;
use App\Repositories\Contracts\PlayerNoteRepositoryInterface;
use App\Repositories\Contracts\UserRepositoryInterface;
use App\Support\AttachmentFileNameSanitizer;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\Facades\Log;
use Spatie\MediaLibrary\MediaCollections\Models\Media;

class PlayerNoteMediaService
{
    public function __construct(
        private readonly MediaRepositoryInterface $mediaRepository,
        private readonly PlayerNoteRepositoryInterface $noteRepository,
        private readonly UserRepositoryInterface $userRepository,
    ) {
    }

    /**
     * Resolve media data for inline response after authorization checks.
     *
     * @return array{path: string, download_name: string, ascii_fallback: string}
     */
    public function resolveInlineMedia(Media $media, int $requestingUserId, ?string $conversion = null): array
    {
        if (!$this->mediaRepository->isNoteAttachment($media, PlayerNote::class, 'adjuntos')) {
            throw new PlayerNoteMediaNotFoundException($media->id);
        }

        $note = $this->noteRepository->findById((int) $media->model_id);
        if (!$note) {
            throw new PlayerNoteNotFoundException((int) $media->model_id);
        }

        $user = $this->userRepository->findById($requestingUserId);

        if (!$user || !Gate::forUser($user)->allows('viewAny', PlayerNote::class)) {
            Log::warning('Unauthorized access to note media', [
                'media_id' => $media->id,
                'note_id' => $note->id,
                'user_id' => $requestingUserId,
            ]);

            throw new UnauthorizedNoteActionException('ver adjuntos');
        }

        if ($note->is_confidential && !Gate::forUser($user)->allows('viewConfidential', PlayerNote::class)) {
            Log::warning('Unauthorized access to confidential note media', [
                'media_id' => $media->id,
                'note_id' => $note->id,
                'user_id' => $requestingUserId,
            ]);

            throw new UnauthorizedNoteActionException('ver adjuntos confidenciales');
        }

        $path = $this->mediaRepository->resolveExistingPath($media, $conversion);
        if ($path === null) {
            throw new PlayerNoteMediaNotFoundException($media->id);
        }

        $downloadName = AttachmentFileNameSanitizer::sanitizeDownloadName(
            (string) ($media->name ?: $media->file_name),
            (string) pathinfo((string) $media->file_name, PATHINFO_EXTENSION),
        );

        return [
            'path' => $path,
            'download_name' => $downloadName,
            'ascii_fallback' => AttachmentFileNameSanitizer::asciiFallback($downloadName),
        ];
    }
}
