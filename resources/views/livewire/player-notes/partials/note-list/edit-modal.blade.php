{{-- MODAL DE EDICIÓN --}}
<div
    x-cloak
    x-show="openEditModal"
    x-transition.opacity
    class="fixed inset-0 z-50 overflow-y-auto px-4 py-6 sm:px-0"
    style="display: none;"
    wire:key="edit-modal"
>
    <div class="fixed inset-0 bg-gray-500 opacity-75" x-on:click="$wire.cancelEdit()"></div>
    <div class="relative mb-6 bg-white rounded-lg overflow-hidden shadow-xl sm:w-full sm:max-w-2xl sm:mx-auto" x-on:click.stop>
        <div class="p-6">
            <h2 class="text-lg font-bold text-gray-900 mb-4">Editar Nota</h2>

            <div class="space-y-4">
                @include('livewire.player-notes.partials.note-list.edit-modal.fields')
                @include('livewire.player-notes.partials.note-list.edit-modal.current-attachments')
                @include('livewire.player-notes.partials.note-list.edit-modal.new-attachments')
            </div>

            @include('livewire.player-notes.partials.note-list.edit-modal.actions')
        </div>
    </div>
</div>
