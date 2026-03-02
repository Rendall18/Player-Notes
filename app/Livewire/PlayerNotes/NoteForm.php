<?php

namespace App\Livewire\PlayerNotes;

use App\DTOs\CreatePlayerNoteDTO;
use App\Exceptions\UnauthorizedNoteActionException;
use App\Livewire\Forms\PlayerNoteForm;
use App\Models\PlayerNote;
use App\Repositories\Contracts\PlayerNoteCategoryRepositoryInterface;
use App\Services\PlayerNoteService;
use App\Support\AttachmentViewFormatter;
use App\Support\PlayerNoteAttachmentRules;
use Illuminate\Foundation\Auth\Access\AuthorizesRequests;
use Illuminate\Support\Facades\Log;
use Illuminate\View\View;
use Livewire\Component;
use Livewire\WithFileUploads;
use Throwable;

class NoteForm extends Component
{
    use AuthorizesRequests, WithFileUploads;

    public int $playerId;
    public PlayerNoteForm $form;
    public array $attachments = [];
    public int $attachmentsInputKey = 0;

    private PlayerNoteService $noteService;
    private PlayerNoteCategoryRepositoryInterface $categoryRepository;

    public function boot(
        PlayerNoteService $noteService,
        PlayerNoteCategoryRepositoryInterface $categoryRepository
    ): void {
        $this->noteService = $noteService;
        $this->categoryRepository = $categoryRepository;
    }

    public function mount(): void
    {
        $this->form = new PlayerNoteForm($this, 'form');
    }

    public function saveNote(): void
    {
        $this->authorize('create', PlayerNote::class);

        $this->form->validate();
        $this->validate(
            PlayerNoteAttachmentRules::uploadRules('attachments'),
            PlayerNoteAttachmentRules::uploadMessages('attachments', 'creación')
        );

        $dto = CreatePlayerNoteDTO::fromArray(
            data: [
                'player_id' => $this->playerId,
                'content' => $this->form->content,
                'priority' => $this->form->priority,
                'category_id' => $this->form->categoryId,
                'is_confidential' => $this->form->isConfidential,
            ],
            authorId: auth()->id(),
            authorIp: request()->ip(),
        );

        try {
            $this->noteService->createNote($dto, $this->attachments);

            $this->form->reset();
            $this->attachments = [];
            $this->attachmentsInputKey++;

            $this->dispatch('noteAdded');
            $this->dispatch('toast', message: 'Nota agregada correctamente.', type: 'success');
        } catch (UnauthorizedNoteActionException $e) {
            $this->dispatch('toast', message: 'No tienes permisos para crear notas.', type: 'error');
        } catch (Throwable $e) {
            Log::error('Error creating note', [
                'player_id' => $this->playerId,
                'user_id' => auth()->id(),
                'error' => $e->getMessage(),
                'trace' => $e->getTraceAsString(),
            ]);

            $this->dispatch('toast', message: 'No se pudo guardar la nota. Inténtalo nuevamente.', type: 'error');
        }
    }

    public function removeAttachment(int $index): void
    {
        if (!isset($this->attachments[$index])) {
            return;
        }

        unset($this->attachments[$index]);
        $this->attachments = array_values($this->attachments);
    }

    /**
     * @return array<int, array{name: string, size: string}>
     */
    public function getAttachmentPreviewsProperty(): array
    {
        return collect($this->attachments)
            ->map(function ($file): array {
                $name = method_exists($file, 'getClientOriginalName')
                    ? (string) $file->getClientOriginalName()
                    : (string) $file;
                $size = method_exists($file, 'getSize')
                    ? AttachmentViewFormatter::humanSize($file->getSize())
                    : '';

                return [
                    'name' => $name,
                    'size' => $size,
                ];
            })
            ->values()
            ->all();
    }

    public function render(): View
    {
        return view('livewire.player-notes.note-form', [
            'categories' => $this->categoryRepository->active(),
            'attachmentAcceptAttribute' => PlayerNoteAttachmentRules::acceptAttribute(),
            'attachmentAllowedTypesLabel' => PlayerNoteAttachmentRules::allowedTypesLabel(),
        ]);
    }
}
