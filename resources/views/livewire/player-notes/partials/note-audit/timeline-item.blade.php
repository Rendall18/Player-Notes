<li class="relative pl-10">
    <span class="absolute left-[10px] top-5 h-3 w-3 rounded-full {{ $item['dot_bg'] }} ring-4 ring-white"></span>

    <article class="rounded-xl border border-gray-200 bg-white p-4 shadow-sm">
        <div class="flex items-start justify-between gap-3">
            <div class="flex items-center gap-2 min-w-0">
                <div class="h-8 w-8 rounded-lg {{ $item['icon_bg'] }} flex items-center justify-center flex-shrink-0">
                    @if($item['event'] === 'created')
                        <svg class="w-4 h-4 {{ $item['icon_color'] }}" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4" />
                        </svg>
                    @elseif($item['event'] === 'updated')
                        <svg class="w-4 h-4 {{ $item['icon_color'] }}" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z" />
                        </svg>
                    @elseif($item['event'] === 'deleted')
                        <svg class="w-4 h-4 {{ $item['icon_color'] }}" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16" />
                        </svg>
                    @else
                        <svg class="w-4 h-4 {{ $item['icon_color'] }}" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
                        </svg>
                    @endif
                </div>
                <div class="min-w-0">
                    <p class="text-sm font-semibold text-gray-800">{{ $item['description'] }}</p>
                    @if($item['causer_name'])
                        <p class="text-xs text-gray-500 mt-0.5 flex items-center gap-1">
                            <span class="inline-flex items-center justify-center w-4 h-4 bg-gray-200 rounded-full text-gray-600 font-bold text-[10px]">
                                {{ $item['causer_initial'] }}
                            </span>
                            {{ $item['causer_name'] }}
                        </p>
                    @endif
                </div>
            </div>
            <time class="text-xs text-gray-400 whitespace-nowrap flex-shrink-0 mt-0.5">
                {{ $item['created_human'] }}
            </time>
        </div>

        @include('livewire.player-notes.partials.note-audit.timeline-item-fields', ['item' => $item])
        @include('livewire.player-notes.partials.note-audit.timeline-item-attachments')
    </article>
</li>
