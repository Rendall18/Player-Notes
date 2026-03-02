<?php

namespace App\Livewire\PlayerNotes;

use App\Models\PlayerNote;
use App\Services\PlayerService;
use Illuminate\Foundation\Auth\Access\AuthorizesRequests;
use Livewire\Component;
use Livewire\WithPagination;
use Illuminate\View\View;

class PlayerSearch extends Component
{
    use AuthorizesRequests, WithPagination;

    public string $search = '';

    public function mount(): void
    {
        $this->authorize('viewAny', PlayerNote::class);
    }

    public function updatingSearch(): void
    {
        $this->resetPage();
    }

    public function render(PlayerService $service):View
    {
        $players = $service->searchPlayers(
            requestingUserId: (int) auth()->id(),
            search:  $this->search,
            perPage: 10
        );

        return view('livewire.player-notes.player-search', compact('players'));
    }
}
