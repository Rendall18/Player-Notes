<?php

namespace App\Services;

use App\Exceptions\UnauthorizedNoteActionException;
use App\Models\PlayerNote;
use App\Repositories\Contracts\PlayerRepositoryInterface;
use App\Repositories\Contracts\UserRepositoryInterface;
use Illuminate\Pagination\LengthAwarePaginator;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\Facades\Log;

class PlayerService
{
    public function __construct(
        private readonly PlayerRepositoryInterface $repository,
        private readonly UserRepositoryInterface $userRepository,
    ) {}

    public function searchPlayers(int $requestingUserId, string $search = '', int $perPage = 10): LengthAwarePaginator
    {
        $user = $this->userRepository->findById($requestingUserId);

        if (!$user || !Gate::forUser($user)->allows('viewAny', PlayerNote::class)) {
            Log::warning('Unauthorized access to player search', [
                'user_id' => $requestingUserId,
                'search' => $search,
            ]);
            throw new UnauthorizedNoteActionException('consultar jugadores');
        }

        return $this->repository->searchPlayers($search, $perPage);
    }
}
