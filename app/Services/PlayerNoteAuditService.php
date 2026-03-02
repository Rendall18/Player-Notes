<?php

namespace App\Services;

use App\Exceptions\PlayerNoteNotFoundException;
use App\Exceptions\UnauthorizedNoteActionException;
use App\Models\PlayerNote;
use App\Repositories\Contracts\ActivityRepositoryInterface;
use App\Repositories\Contracts\PlayerNoteCategoryRepositoryInterface;
use App\Repositories\Contracts\PlayerNoteRepositoryInterface;
use App\Repositories\Contracts\UserRepositoryInterface;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\Facades\Log;

class PlayerNoteAuditService
{
    public function __construct(
        private readonly PlayerNoteRepositoryInterface $noteRepository,
        private readonly UserRepositoryInterface $userRepository,
        private readonly ActivityRepositoryInterface $activityRepository,
        private readonly PlayerNoteCategoryRepositoryInterface $categoryRepository,
    ) {
    }

    public function openNoteForAudit(int $noteId, int $requestingUserId): PlayerNote
    {
        $user = $this->userRepository->findById($requestingUserId);

        if (!$user || !Gate::forUser($user)->allows('viewAudit', PlayerNote::class)) {
            Log::warning('Unauthorized access to note audit', [
                'note_id' => $noteId,
                'user_id' => $requestingUserId,
            ]);

            throw new UnauthorizedNoteActionException('consultar auditoría');
        }

        $note = $this->noteRepository->findWithTrashedByIdWithMedia($noteId);
        if (!$note) {
            throw new PlayerNoteNotFoundException($noteId);
        }

        if ($note->is_confidential && !Gate::forUser($user)->allows('viewConfidential', PlayerNote::class)) {
            Log::warning('Unauthorized access to confidential note audit', [
                'note_id' => $noteId,
                'user_id' => $requestingUserId,
            ]);

            throw new UnauthorizedNoteActionException('consultar auditoría confidencial');
        }

        return $note;
    }

    /**
     * @return array{activities: Collection<int, \Spatie\Activitylog\Models\Activity>, categories: Collection}
     */
    public function getTimelineSourceData(int $noteId): array
    {
        return [
            'activities' => $this->activityRepository->getBySubject(PlayerNote::class, $noteId),
            'categories' => $this->categoryRepository->nameMap(),
        ];
    }
}
