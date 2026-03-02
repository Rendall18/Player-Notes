            {{-- Botón --}}
            <div class="flex justify-end border-t border-gray-50 pt-4">
                <button
                    type="button"
                    wire:click.prevent="saveNote"
                    wire:loading.attr="disabled"
                    wire:target="saveNote"
                    class="bg-indigo-600 text-white px-6 py-2.5 rounded-lg font-medium shadow-sm hover:bg-indigo-700 transition-colors duration-200 flex items-center gap-2 disabled:opacity-50"
                >
                    <span wire:loading.remove wire:target="saveNote">Guardar Nota</span>
                    <span wire:loading wire:target="saveNote" class="flex items-center gap-2">
                        <svg class="animate-spin h-4 w-4 text-white" fill="none" viewBox="0 0 24 24">
                            <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
                            <path class="opacity-75" fill="currentColor"
                                d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z">
                            </path>
                        </svg>
                        Guardando...
                    </span>
                </button>
            </div>
