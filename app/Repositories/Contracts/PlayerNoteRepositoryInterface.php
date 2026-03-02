<?php

namespace App\Repositories\Contracts;

use App\DTOs\CreatePlayerNoteDTO;
use App\DTOs\UpdatePlayerNoteDTO;
use App\Models\PlayerNote;
use Illuminate\Pagination\LengthAwarePaginator;

interface PlayerNoteRepositoryInterface
{
    public function getByPlayer(
        int   $playerId,
        array $filters = [],
        int   $perPage = 10,
        int   $page = 1
    ): LengthAwarePaginator;

    public function findById(int $id): ?PlayerNote;

    public function findByIdWithMedia(int $id): ?PlayerNote;

    public function findWithTrashedByIdWithMedia(int $id): ?PlayerNote;

    public function create(CreatePlayerNoteDTO $dto): PlayerNote;

    public function update(UpdatePlayerNoteDTO $dto): PlayerNote;

    public function softDelete(int $id): bool;
}
