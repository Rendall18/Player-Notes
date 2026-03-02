<div class="flex justify-end gap-3 transition-opacity duration-200">
    @can('viewAudit', \App\Models\PlayerNote::class)
        <button type="button" wire:click="openAudit({{ $note->id }})" x-on:click.stop x-on:mousedown.stop
            class="text-gray-400 hover:text-indigo-600 p-2 rounded-lg hover:bg-indigo-50 transition-colors flex items-center justify-center border border-transparent hover:border-indigo-200"
            title="Ver auditoría">
            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                    d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z" />
            </svg>
        </button>
    @endcan

    @can('update', $note)
        <button type="button" wire:click="startEdit({{ $note->id }})" x-on:click.stop x-on:mousedown.stop
            class="text-indigo-600 hover:text-indigo-800 p-2 rounded-lg hover:bg-indigo-100 transition-colors flex items-center justify-center border border-transparent hover:border-indigo-200 shadow-sm sm:shadow-none"
            title="Editar nota">
            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                    d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z" />
            </svg>
        </button>
    @endcan

    @can('delete', $note)
        <button type="button" wire:click="askDelete({{ $note->id }})" x-on:click.stop x-on:mousedown.stop
            class="text-rose-500 hover:text-rose-700 p-2 rounded-lg hover:bg-rose-100 transition-colors flex items-center justify-center border border-transparent hover:border-rose-200 shadow-sm sm:shadow-none"
            title="Eliminar nota">
            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                    d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16" />
            </svg>
        </button>
    @endcan
</div>
