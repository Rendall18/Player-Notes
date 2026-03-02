            {{-- Adjuntos --}}
            <div class="mb-6">
                <label class="block text-sm font-medium text-gray-700 mb-1">Adjuntos</label>
                <input
                    id="create-attachments-input-{{ $attachmentsInputKey }}"
                    wire:key="create-attachments-{{ $attachmentsInputKey }}"
                    type="file"
                    wire:model="attachments"
                    multiple
                    accept="{{ $attachmentAcceptAttribute }}"
                    class="sr-only"
                >

                <div
                    class="rounded-xl border-2 border-dashed p-4 transition-colors duration-200 bg-gray-50/70 @error('attachments') border-rose-300 @else border-gray-200 hover:border-indigo-300 @enderror @error('attachments.*') border-rose-300 @enderror"
                >
                    <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
                        <div class="flex items-start gap-3">
                            <div class="w-10 h-10 rounded-lg bg-indigo-100 text-indigo-600 flex items-center justify-center flex-shrink-0">
                                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                        d="M7 16a4 4 0 01-.88-7.903A5 5 0 1115.9 6L16 6a5 5 0 011 9.9M9 19l3 3m0 0l3-3m-3 3V10" />
                                </svg>
                            </div>
                            <div>
                                <p class="text-sm font-medium text-gray-700">Carga de adjuntos</p>
                                <p class="text-xs text-gray-500 mt-0.5">Hasta 5 archivos. Máximo 10 MB por archivo.</p>
                                <p class="text-xs text-gray-400 mt-1">{{ $attachmentAllowedTypesLabel }}</p>
                            </div>
                        </div>
                        <label
                            for="create-attachments-input-{{ $attachmentsInputKey }}"
                            class="inline-flex items-center justify-center gap-2 bg-white border border-indigo-200 text-indigo-700 text-sm font-medium px-4 py-2 rounded-lg hover:bg-indigo-50 hover:border-indigo-300 transition-colors"
                        >
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4" />
                            </svg>
                            Seleccionar archivos
                        </label>
                    </div>

                    @if(!empty($attachments))
                        <div class="mt-3 space-y-1.5">
                            @foreach($this->attachmentPreviews as $index => $attachment)
                                <div class="flex items-center justify-between gap-2 bg-white border border-gray-200 rounded-lg px-3 py-2 text-xs">
                                    <div class="flex items-center gap-2 min-w-0">
                                        <svg class="w-4 h-4 text-gray-400 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                d="M7 7V3a1 1 0 011-1h8l4 4v14a2 2 0 01-2 2H8a2 2 0 01-2-2V7z" />
                                        </svg>
                                        <span class="truncate text-gray-700">{{ $attachment['name'] }}</span>
                                    </div>
                                    <div class="flex items-center gap-3">
                                        @if($attachment['size'] !== '')
                                            <span class="text-[11px] text-gray-400 whitespace-nowrap">{{ $attachment['size'] }}</span>
                                        @endif
                                        <button
                                            type="button"
                                            wire:click="removeAttachment({{ $index }})"
                                            class="text-rose-500 hover:text-rose-700 font-semibold"
                                            title="Quitar archivo"
                                        >
                                            Quitar
                                        </button>
                                    </div>
                                </div>
                            @endforeach
                        </div>
                    @endif
                </div>

                <div wire:loading wire:target="attachments" class="text-xs text-indigo-600 mt-2 flex items-center gap-2">
                    <svg class="w-4 h-4 animate-spin" viewBox="0 0 24 24" fill="none">
                        <circle cx="12" cy="12" r="10" stroke="currentColor" stroke-width="3" class="opacity-20"></circle>
                        <path d="M22 12a10 10 0 00-10-10" stroke="currentColor" stroke-width="3" class="opacity-90"></path>
                    </svg>
                    Subiendo archivos...
                </div>

                @error('attachments')
                    <p class="text-rose-500 text-sm mt-2">{{ $message }}</p>
                @enderror

                @error('attachments.*')
                    <p class="text-rose-500 text-sm mt-2">{{ $message }}</p>
                @enderror
            </div>
