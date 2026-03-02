<div
    class="bg-white overflow-hidden shadow-sm sm:rounded-lg p-6 border border-gray-100"
    x-data="{
        openEditModal: @js($showEditModal),
        openDeleteModal: @js($showDeleteModal),
    }"
    x-on:note-edit-modal-open.window="openEditModal = true"
    x-on:note-edit-modal-close.window="openEditModal = false"
    x-on:note-delete-modal-open.window="openDeleteModal = true"
    x-on:note-delete-modal-close.window="openDeleteModal = false"
>
    @include('livewire.player-notes.partials.note-list.header')
    @include('livewire.player-notes.partials.note-list.filters')
    @include('livewire.player-notes.partials.note-list.table')
    @include('livewire.player-notes.partials.note-list.edit-modal')
    @include('livewire.player-notes.partials.note-list.delete-modal')
    @can('viewAudit', \App\Models\PlayerNote::class)
        @livewire('player-notes.note-audit-log', ['noteId' => null], key('audit-modal-' . $playerId))
    @endcan
</div>
