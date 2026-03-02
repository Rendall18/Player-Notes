<tr class="hover:bg-indigo-50/30 transition-colors duration-150 group"
    wire:key="note-row-{{ $note->id }}">
    <td class="px-6 py-4 whitespace-nowrap">
        <div class="flex flex-col">
            <span class="text-gray-900 font-medium">{{ $note->created_at->format('d M, Y') }}</span>
            <span class="text-gray-400 text-xs">{{ $note->created_at->format('H:i') }}</span>
        </div>
    </td>
    <td class="px-6 py-4 whitespace-nowrap">
        <div class="flex items-center gap-2">
            <div
                class="w-8 h-8 rounded-full bg-indigo-100 flex items-center justify-center text-indigo-700 font-bold text-xs">
                {{ substr($note->author->name, 0, 1) }}
            </div>
            <span class="text-gray-700 font-medium">{{ $note->author->name }}</span>
        </div>
    </td>
    <td class="px-6 py-4">
        <div class="flex flex-wrap gap-2">
            <x-badge :variant="match ($note->priority) { 'normal' => 'emerald', 'high' => 'amber', 'critical' => 'rose', default => 'gray'}">
                {{ $note->priority_label }}
            </x-badge>

            @if($note->category)
                <x-badge variant="indigo">
                    {{ $note->category->name }}
                </x-badge>
            @endif

            @if($note->is_confidential)
                <x-badge variant="purple">
                    <svg class="w-3 h-3 mr-1" fill="currentColor" viewBox="0 0 20 20">
                        <path fill-rule="evenodd"
                            d="M5 9V7a5 5 0 0110 0v2a2 2 0 012 2v5a2 2 0 01-2 2H5a2 2 0 01-2-2v-5a2 2 0 012-2zm8-2v2H7V7a3 3 0 016 0z"
                            clip-rule="evenodd" />
                    </svg>
                    Confidencial
                </x-badge>
            @endif
        </div>
    </td>
    <td class="px-6 py-4">
        <p class="text-gray-700 line-clamp-2" title="{{ $note->content }}">
            {{ $note->content }}
        </p>

        @include('livewire.player-notes.partials.note-list.row-attachments', ['note' => $note])
    </td>
    <td class="px-6 py-4 text-right whitespace-nowrap">
        @include('livewire.player-notes.partials.note-list.row-actions', ['note' => $note])
    </td>
</tr>
