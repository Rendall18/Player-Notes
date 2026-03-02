<?php

namespace App\Livewire\PlayerNotes;

use App\Exceptions\PlayerNoteNotFoundException;
use App\Exceptions\UnauthorizedNoteActionException;
use App\Models\PlayerNote;
use App\Services\PlayerNoteAuditService;
use App\Support\PlayerNoteAuditTimelineFormatter;
use Illuminate\Foundation\Auth\Access\AuthorizesRequests;
use Illuminate\View\View;
use Livewire\Attributes\On;
use Livewire\Component;

class NoteAuditLog extends Component
{
    use AuthorizesRequests;

    public ?int $noteId = null;
    public bool $show = false;
    public ?PlayerNote $note = null;

    private PlayerNoteAuditService $auditService;
    private PlayerNoteAuditTimelineFormatter $timelineFormatter;

    public function boot(
        PlayerNoteAuditService $auditService,
        PlayerNoteAuditTimelineFormatter $timelineFormatter
    ): void
    {
        $this->auditService = $auditService;
        $this->timelineFormatter = $timelineFormatter;
    }

    public function mount(?int $noteId = null): void
    {
        $this->authorize('viewAudit', PlayerNote::class);

        $this->noteId = $noteId;
    }

    #[On('open-note-audit')]
    public function openFor(int $noteId): void
    {
        $this->noteId = $noteId;
        $this->open();
    }

    public function open(): void
    {
        if (!$this->noteId) {
            return;
        }

        try {
            $this->note = $this->auditService->openNoteForAudit($this->noteId, (int) auth()->id());
        } catch (PlayerNoteNotFoundException) {
            $this->dispatch('toast', message: 'La nota no existe.', type: 'error');
            return;
        } catch (UnauthorizedNoteActionException) {
            $this->dispatch('toast', message: 'No tienes permisos para consultar esta auditoría.', type: 'error');
            return;
        }

        $this->show = true;
        $this->dispatch('note-audit-modal-open', noteId: $this->noteId);
    }

    public function close(): void
    {
        $this->show = false;
        $this->dispatch('note-audit-modal-close', noteId: $this->noteId);
    }

    public function render(): View
    {
        $timelineEntries = [];

        if ($this->show && $this->note && $this->noteId) {
            $sourceData = $this->auditService->getTimelineSourceData($this->noteId);
            $activities = $sourceData['activities'];
            $categories = $sourceData['categories'];

            $timelineEntries = $activities
                ->map(fn($activity) => $this->timelineFormatter->format($activity, $categories))
                ->values()
                ->all();
        }

        return view('livewire.player-notes.note-audit-log', compact('timelineEntries'));
    }
}
