    {{-- MODAL DE ELIMINACIÓN --}}
    <div
        x-cloak
        x-show="openDeleteModal"
        x-transition.opacity
        class="fixed inset-0 z-50 overflow-y-auto px-4 py-6 sm:px-0"
        style="display: none;"
        wire:key="delete-modal"
    >
        <div class="fixed inset-0 bg-gray-500 opacity-75" x-on:click="$wire.cancelDelete()"></div>
        <div class="relative mb-6 bg-white rounded-lg overflow-hidden shadow-xl sm:w-full sm:max-w-md sm:mx-auto" x-on:click.stop>
            <div class="p-6 text-center">
                <div class="flex items-center justify-center w-16 h-16 mx-auto bg-rose-50 rounded-full mb-4">
                    <svg class="w-8 h-8 text-rose-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z" />
                    </svg>
                </div>

                <h2 class="text-xl font-bold text-gray-900 mb-2">¿Eliminar esta nota?</h2>
                <p class="text-gray-500 mb-8 leading-relaxed">
                    Esta acción eliminará permanentemente la nota seleccionada del historial.
                </p>

                <div class="flex gap-4 px-1">
                    <x-secondary-button wire:click="cancelDelete" class="flex-1 justify-center py-2.5">
                        Cancelar
                    </x-secondary-button>
                    <x-danger-button wire:click="deleteNote" wire:loading.attr="disabled" wire:target="deleteNote"
                        class="flex-1 justify-center py-2.5 shadow-lg shadow-rose-100">
                        <span wire:loading.remove wire:target="deleteNote">Confirmar</span>
                        <span wire:loading wire:target="deleteNote">Eliminando...</span>
                    </x-danger-button>
                </div>
            </div>
        </div>
    </div>
