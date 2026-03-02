<?php

namespace App\Repositories;

use App\DTOs\CreatePlayerNoteDTO;
use App\DTOs\UpdatePlayerNoteDTO;
use App\Exceptions\PlayerNoteNotFoundException;
use App\Models\PlayerNote;
use App\Repositories\Contracts\PlayerNoteRepositoryInterface;
use Illuminate\Pagination\LengthAwarePaginator;

class PlayerNoteRepository implements PlayerNoteRepositoryInterface
{
    public function getByPlayer(
        int $playerId,
        array $filters = [],
        int $perPage = 10,
        int $page = 1
    ): LengthAwarePaginator {
        $query = PlayerNote::query()
            ->with(['author', 'category', 'media'])
            ->where('player_id', $playerId);

        // Category filter
        if (!empty($filters['category_id'])) {
            $query->where('category_id', $filters['category_id']);
        }

        // Priority filter
        if (!empty($filters['priority'])) {
            $query->where('priority', $filters['priority']);
        }

        // Confidential filter: exclude if the user doesn't have permission
        if (isset($filters['exclude_confidential']) && $filters['exclude_confidential']) {
            $query->where('is_confidential', false);
        }

        // Date filter
        if (!empty($filters['date_from'])) {
            $query->whereDate('created_at', '>=', $filters['date_from']);
        }

        if (!empty($filters['date_to'])) {
            $query->whereDate('created_at', '<=', $filters['date_to']);
        }

        // Search filter (keyword)
        if (!empty($filters['search'])) {
            $search = mb_strtolower(trim((string) $filters['search']), 'UTF-8');
            $query->where(function ($q) use ($search) {
                $q->whereRaw('LOWER(content) LIKE ?', ['%' . $search . '%']);
            });
        }

        return $query->orderByDesc('created_at')
            ->orderByDesc('id')
            ->paginate($perPage, ['*'], 'page', $page);
    }

    public function findById(int $id): ?PlayerNote
    {
        return PlayerNote::withoutTrashed()->find($id);
    }

    public function findByIdWithMedia(int $id): ?PlayerNote
    {
        return PlayerNote::withoutTrashed()
            ->with('media')
            ->find($id);
    }

    public function findWithTrashedByIdWithMedia(int $id): ?PlayerNote
    {
        return PlayerNote::withTrashed()
            ->with('media')
            ->find($id);
    }

    public function create(CreatePlayerNoteDTO $dto): PlayerNote
    {
        return PlayerNote::create([
            'player_id' => $dto->playerId,
            'author_id' => $dto->authorId,
            'category_id' => $dto->categoryId,
            'content' => $dto->content,
            'priority' => $dto->priority,
            'is_confidential' => $dto->isConfidential,
            'author_ip' => $dto->authorIp,
        ]);
    }

    public function update(UpdatePlayerNoteDTO $dto): PlayerNote
    {
        $note = $this->findById($dto->noteId);

        if (!$note) {
            throw new PlayerNoteNotFoundException($dto->noteId);
        }

        $note->update([
            'content' => $dto->content,
            'priority' => $dto->priority,
            'category_id' => $dto->categoryId,
            'is_confidential' => $dto->isConfidential,
        ]);

        return $note->fresh();
    }

    public function softDelete(int $id): bool
    {
        $note = $this->findById($id);

        if (!$note) {
            return false;
        }

        return (bool) $note->delete();
    }
}
