<div class="bg-white overflow-hidden shadow-sm sm:rounded-lg p-6 border border-gray-100"
    x-data="{ content: @entangle('form.content') }">

    @can('create', \App\Models\PlayerNote::class)
        <h3 class="text-lg font-semibold text-gray-800 mb-4 flex items-center gap-2">
            <svg class="w-5 h-5 text-indigo-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                    d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z" />
            </svg>
            Agregar Nota
        </h3>

        <form novalidate>
            @include('livewire.player-notes.partials.note-form.content-field')
            @include('livewire.player-notes.partials.note-form.meta-fields')
            @include('livewire.player-notes.partials.note-form.attachments-create')
            @include('livewire.player-notes.partials.note-form.submit-actions')
        </form>
    @else
        <div class="bg-gray-50 rounded-lg p-4 flex items-center gap-3 text-gray-500">
            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                    d="M12 15v2m0 0v2m0-2h2m-2 0h-2m8-3V7a2 2 0 00-2-2H6a2 2 0 00-2 2v10a2 2 0 002 2h7" />
            </svg>
            <p class="text-sm">No tienes permisos para agregar notas.</p>
        </div>
    @endcan
</div>
