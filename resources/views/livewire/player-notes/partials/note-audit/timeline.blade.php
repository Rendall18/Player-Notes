<div class="relative max-h-[26rem] overflow-y-auto pr-1">
    <span class="absolute left-[15px] top-2 bottom-2 w-px bg-gradient-to-b from-gray-100 via-gray-200 to-gray-100"></span>
    <ul class="space-y-4">
        @foreach($timelineEntries as $item)
            @include('livewire.player-notes.partials.note-audit.timeline-item', [
                'item' => $item,
            ])
        @endforeach
    </ul>
</div>
