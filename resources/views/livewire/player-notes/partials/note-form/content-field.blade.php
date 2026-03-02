            {{-- Contenido --}}
            <div class="mb-4">
                <label class="block text-sm font-medium text-gray-700 mb-1">
                    Nota <span class="text-rose-500">*</span>
                </label>

                <textarea
                    wire:model.debounce.250ms="form.content"
                    rows="4"
                    maxlength="1000"
                    placeholder="Escribe tu observación sobre el jugador..."
                    class="w-full border-gray-300 rounded-lg shadow-sm focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500 transition-all duration-200 @error('form.content') border-rose-500 @enderror"
                ></textarea>

                @error('form.content')
                    <p class="text-rose-500 text-sm mt-1 flex items-center gap-1">
                        <svg class="w-4 h-4" fill="currentColor" viewBox="0 0 20 20">
                            <path fill-rule="evenodd"
                                d="M18 10a8 8 0 11-16 0 8 8 0 0116 0zm-7 4a1 1 0 11-2 0 1 1 0 012 0zm-1-9a1 1 0 00-1 1v4a1 1 0 102 0V6a1 1 0 00-1-1z"
                                clip-rule="evenodd" />
                        </svg>
                        {{ $message }}
                    </p>
                @enderror

                {{-- Contador --}}
                <div class="flex justify-between items-center text-gray-400 text-xs mt-1.5 px-1">
                    <span
                        :class="content.length > 900 ? 'text-amber-500 font-medium' : ''"
                        x-text="content.length + '/1000 caracteres'"
                    ></span>
                    <span x-show="content.length > 0" x-transition class="text-indigo-400">Escribiendo...</span>
                </div>
            </div>
