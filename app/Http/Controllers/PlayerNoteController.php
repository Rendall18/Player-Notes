<?php

namespace App\Http\Controllers;

use App\Models\PlayerNote;
use App\Repositories\Contracts\UserRepositoryInterface;
use Illuminate\View\View;

class PlayerNoteController extends Controller
{
    public function __construct(
        private readonly UserRepositoryInterface $userRepository
    ) {
    }

    public function players(): View
    {
        $this->authorize('viewAny', PlayerNote::class);

        return view('player-notes.players');
    }

    public function index(int $playerId): View
    {
        $this->authorize('viewAny', PlayerNote::class);

        $player = $this->userRepository->findById($playerId);

        if (!$player) {
            abort(404);
        }

        return view('player-notes.index', compact('player'));
    }
}
