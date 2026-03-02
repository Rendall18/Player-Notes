<?php

namespace App\Repositories\Contracts;

use Illuminate\Pagination\LengthAwarePaginator;

interface PlayerRepositoryInterface
{
    public function searchPlayers(string $search, int $perPage): LengthAwarePaginator;
}