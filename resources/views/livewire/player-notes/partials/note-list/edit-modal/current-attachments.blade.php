<div>
    <label class="block text-sm font-medium text-gray-700 mb-1">Adjuntos actuales</label>
    @if(empty($existingAttachments))
        <p class="text-xs text-gray-500">Esta nota no tiene adjuntos.</p>
    @else
        <div class="grid grid-cols-1 sm:grid-cols-2 gap-2">
            @foreach($existingAttachments as $attachment)
                @php
                    $isMarkedForDelete = in_array($attachment['id'], $attachmentsToDelete, true);
                @endphp
                <div class="text-left border rounded-lg p-2 transition-colors duration-150 {{ $isMarkedForDelete ? 'border-rose-400 bg-rose-50' : 'border-gray-200 hover:border-indigo-300' }}">
                    <div class="flex items-center gap-2 justify-between">
                        <a
                            href="{{ $attachment['url'] }}"
                            target="_blank"
                            class="flex items-center gap-2 min-w-0 hover:opacity-90 transition-opacity"
                            title="Abrir adjunto"
                        >
                            @if($attachment['is_image'] && $attachment['thumbnail_url'])
                                <img src="{{ $attachment['thumbnail_url'] }}" alt="{{ $attachment['name'] }}"
                                    class="w-10 h-10 rounded object-cover border border-gray-200">
                            @else
                                <svg class="w-5 h-5 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                        d="M15.172 7l-6.586 6.586a2 2 0 102.828 2.828L18 9.828a4 4 0 10-5.656-5.656L5.757 10.757a6 6 0 108.486 8.486L20 13" />
                                </svg>
                            @endif
                            <div class="min-w-0">
                                <p class="text-xs font-medium text-gray-700 truncate">{{ $attachment['name'] }}</p>
                                <p class="text-[11px] {{ $isMarkedForDelete ? 'text-rose-600' : 'text-gray-500' }}">
                                    {{ $isMarkedForDelete ? 'Se eliminará al guardar' : 'Se conservará' }}
                                </p>
                            </div>
                        </a>
                        <button
                            type="button"
                            wire:click="toggleAttachmentDelete({{ $attachment['id'] }})"
                            class="ml-2 text-xs font-semibold px-2 py-1 rounded-md border transition-colors {{ $isMarkedForDelete ? 'text-indigo-700 border-indigo-300 bg-indigo-50 hover:bg-indigo-100' : 'text-rose-600 border-rose-200 bg-rose-50 hover:bg-rose-100' }}"
                        >
                            {{ $isMarkedForDelete ? 'Deshacer' : 'Quitar' }}
                        </button>
                    </div>
                </div>
            @endforeach
        </div>
    @endif
</div>
