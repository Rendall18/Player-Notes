<?php

namespace App\Livewire\PlayerNotes;

use App\DTOs\UpdatePlayerNoteDTO;
use App\Exceptions\PlayerNoteNotFoundException;
use App\Exceptions\UnauthorizedNoteActionException;
use App\Livewire\Forms\PlayerNoteEditForm;
use App\Models\PlayerNote;
use App\Repositories\Contracts\PlayerNoteCategoryRepositoryInterface;
use App\Services\PlayerNoteService;
use App\Support\AttachmentViewFormatter;
use App\Support\PlayerNoteAttachmentRules;
use Illuminate\Foundation\Auth\Access\AuthorizesRequests;
use Illuminate\View\View;
use Livewire\Attributes\On;
use Livewire\Component;
use Livewire\WithFileUploads;
use Livewire\WithPagination;
use Throwable;

class NoteList extends Component
{
    use AuthorizesRequests, WithPagination, WithFileUploads;

    public int $playerId;
    public string $filterPriority = '';
    public string $filterDateFrom = '';
    public string $filterDateTo = '';
    public ?int $filterCategoryId = null;
    public string $search = '';

    public ?int $editingNoteId = null;
    public PlayerNoteEditForm $editForm;
    public bool $showEditModal = false;
    public array $editAttachments = [];
    public array $existingAttachments = [];
    public array $attachmentsToDelete = [];
    public int $editAttachmentsInputKey = 0;

    public ?int $confirmingDeleteId = null;
    public bool $showDeleteModal = false;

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
        $this->authorize('viewAny', PlayerNote::class);
    }

    #[On('noteAdded')]
    public function refresh(): void
    {
        $this->resetPage();
    }

    public function updatingFilterPriority(): void
    {
        $this->resetPage();
    }

    public function updatingFilterCategoryId(): void
    {
        $this->resetPage();
    }

    public function updatingSearch(): void
    {
        $this->resetPage();
    }

    public function startEdit(int $noteId): void
    {
        try {
            $note = $this->noteService->getNoteForEditing($noteId, (int) auth()->id());
        } catch (PlayerNoteNotFoundException) {
            $this->dispatch('toast', message: 'La nota no existe.', type: 'error');
            return;
        } catch (UnauthorizedNoteActionException) {
            $this->dispatch('toast', message: 'No tienes permisos para editar esta nota.', type: 'error');
            return;
        }

        $this->editingNoteId = $noteId;
        $this->editForm->content = $note->content;
        $this->editForm->priority = $note->priority;
        $this->editForm->categoryId = $note->category_id;
        $this->editForm->isConfidential = (bool) $note->is_confidential;
        $this->editAttachments = [];
        $this->attachmentsToDelete = [];
        $this->existingAttachments = $this->mapExistingAttachmentsForEdit($note);

        $this->showEditModal = true;
        $this->dispatch('note-edit-modal-open');
    }

    public function toggleAttachmentDelete(int $mediaId): void
    {
        if (in_array($mediaId, $this->attachmentsToDelete, true)) {
            $this->attachmentsToDelete = array_values(
                array_filter(
                    $this->attachmentsToDelete,
                    fn($id) => (int) $id !== $mediaId
                )
            );
            return;
        }

        $this->attachmentsToDelete[] = $mediaId;
    }

    public function openAudit(int $noteId): void
    {
        $this->dispatch('open-note-audit', noteId: $noteId);
    }

    public function removeEditAttachment(int $index): void
    {
        if (!isset($this->editAttachments[$index])) {
            return;
        }

        unset($this->editAttachments[$index]);
        $this->editAttachments = array_values($this->editAttachments);
    }

    public function cancelEdit(): void
    {
        $this->showEditModal = false;
        $this->editingNoteId = null;
        $this->editForm->reset();
        $this->editAttachments = [];
        $this->existingAttachments = [];
        $this->attachmentsToDelete = [];
        $this->editAttachmentsInputKey++;
        $this->dispatch('note-edit-modal-close');
    }

    public function saveEdit(): void
    {
        if (!$this->editingNoteId) {
            return;
        }

        $this->editForm->validate();
        $this->validate(
            array_merge(
                PlayerNoteAttachmentRules::uploadRules('editAttachments'),
                PlayerNoteAttachmentRules::deleteSelectionRules('attachmentsToDelete'),
            ),
            PlayerNoteAttachmentRules::uploadMessages('editAttachments', 'edición'),
        );

        try {
            $dto = UpdatePlayerNoteDTO::fromArray([
                'note_id' => $this->editingNoteId,
                'content' => $this->editForm->content,
                'priority' => $this->editForm->priority,
                'category_id' => $this->editForm->categoryId,
                'is_confidential' => $this->editForm->isConfidential,
            ]);

            $this->noteService->updateNote(
                $dto,
                (int) auth()->id(),
                $this->attachmentsToDelete,
                $this->editAttachments,
            );

            $this->cancelEdit();
            $this->dispatch('noteAdded');
            $this->dispatch('toast', message: 'Nota actualizada.', type: 'success');
        } catch (PlayerNoteNotFoundException) {
            $this->dispatch('toast', message: 'La nota no existe.', type: 'error');
        } catch (UnauthorizedNoteActionException) {
            $this->dispatch('toast', message: 'No tienes permisos para editar esta nota.', type: 'error');
        } catch (Throwable $e) {
            report($e);
            $this->dispatch('toast', message: 'Error al actualizar la nota.', type: 'error');
        }
    }

    public function askDelete(int $noteId): void
    {
        $this->confirmingDeleteId = $noteId;
        $this->showDeleteModal = true;
        $this->dispatch('note-delete-modal-open');
    }

    public function cancelDelete(): void
    {
        $this->confirmingDeleteId = null;
        $this->showDeleteModal = false;
        $this->dispatch('note-delete-modal-close');
    }

    public function deleteNote(): void
    {
        if (!$this->confirmingDeleteId) {
            return;
        }

        try {
            $deleted = $this->noteService->deleteNote($this->confirmingDeleteId, (int) auth()->id());

            if (!$deleted) {
                $this->dispatch('toast', message: 'La nota no existe.', type: 'error');
                return;
            }

            $this->dispatch('toast', message: 'Nota eliminada.', type: 'success');
        } catch (UnauthorizedNoteActionException) {
            $this->dispatch('toast', message: 'No tienes permisos para eliminar esta nota.', type: 'error');
        } catch (Throwable $e) {
            report($e);
            $this->dispatch('toast', message: 'Error al eliminar.', type: 'error');
        } finally {
            $this->cancelDelete();
        }
    }

    /**
     * @return array<int, array{name: string, size: string}>
     */
    public function getEditAttachmentPreviewsProperty(): array
    {
        return collect($this->editAttachments)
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

    /**
     * @return array<int, array{id:int,name:string,mime_type:string,is_image:bool,url:string,thumbnail_url:?string}>
     */
    private function mapExistingAttachmentsForEdit(PlayerNote $note): array
    {
        return $note->getMedia('adjuntos')
            ->map(function ($media): array {
                $isImage = AttachmentViewFormatter::isImageMime($media->mime_type);

                return [
                    'id' => (int) $media->id,
                    'name' => (string) $media->name,
                    'mime_type' => (string) $media->mime_type,
                    'is_image' => $isImage,
                    'url' => route('player-notes.media.show', ['media' => $media->id], false),
                    'thumbnail_url' => $isImage
                        ? route('player-notes.media.show', ['media' => $media->id, 'conversion' => 'thumbnail'], false)
                        : null,
                ];
            })
            ->values()
            ->all();
    }

    /**
     * @return array<int, array{
     *   id:int,
     *   name:string,
     *   url:string,
     *   is_image:bool,
     *   thumbnail_url:?string,
     *   icon_label:string
     * }>
     */
    private function mapAttachmentsForRow(PlayerNote $note): array
    {
        return $note->getMedia('adjuntos')
            ->map(function ($media): array {
                $fileName = (string) $media->file_name;
                $mimeType = (string) $media->mime_type;
                $isImage = AttachmentViewFormatter::isImageMime($mimeType);

                return [
                    'id' => (int) $media->id,
                    'name' => (string) $media->name,
                    'url' => route('player-notes.media.show', ['media' => $media->id], false),
                    'is_image' => $isImage,
                    'thumbnail_url' => $isImage
                        ? route('player-notes.media.show', ['media' => $media->id, 'conversion' => 'thumbnail'], false)
                        : null,
                    'icon_label' => AttachmentViewFormatter::iconFor($fileName, $mimeType),
                ];
            })
            ->values()
            ->all();
    }

    public function render(): View
    {
        $filters = array_filter([
            'priority' => $this->filterPriority,
            'category_id' => $this->filterCategoryId,
            'date_from' => $this->filterDateFrom,
            'date_to' => $this->filterDateTo,
            'search' => $this->search,
        ]);

        $notes = $this->noteService->getNotes(
            playerId: $this->playerId,
            requestingUserId: (int) auth()->id(),
            filters: $filters,
            perPage: 10,
            page: request()->integer('page', 1),
        );

        $notes->getCollection()->transform(function (PlayerNote $note): PlayerNote {
            $note->setAttribute('attachments_view', $this->mapAttachmentsForRow($note));

            return $note;
        });

        $categories = $this->categoryRepository->active();

        return view('livewire.player-notes.note-list', [
            'notes' => $notes,
            'categories' => $categories,
            'attachmentAcceptAttribute' => PlayerNoteAttachmentRules::acceptAttribute(),
            'attachmentAllowedTypesLabel' => PlayerNoteAttachmentRules::allowedTypesLabel(),
        ]);
    }
}
