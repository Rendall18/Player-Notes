<?php

namespace App\Repositories;

use App\Models\User;
use App\Repositories\Contracts\PlayerRepositoryInterface;
use App\Support\PlayerNoteAcl;
use Illuminate\Pagination\LengthAwarePaginator;

class PlayerRepository implements PlayerRepositoryInterface
{
    public function searchPlayers(string $search, int $perPage): LengthAwarePaginator
    {
        $term = mb_strtolower(trim($search), 'UTF-8');
        $like = '%' . $term . '%';

        return User::query()
            ->whereDoesntHave('roles', fn($query) => $query->whereIn('name', PlayerNoteAcl::staffRoles()))
            ->where(function ($query) use ($like) {
                $query->whereRaw('LOWER(name) LIKE ?', [$like])
                    ->orWhereRaw('LOWER(email) LIKE ?', [$like]);
            })
            ->withCount('playerNotes')
            ->withMax('playerNotes', 'created_at')
            ->orderByDesc('player_notes_max_created_at')
            ->orderBy('name')
            ->paginate($perPage);
    }
}
