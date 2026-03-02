<div
    class="text-left"
    x-data="{ openAudit: @js($show) }"
    x-on:note-audit-modal-open.window="openAudit = true"
    x-on:note-audit-modal-close.window="openAudit = false"
>
    <div
        x-cloak
        x-show="openAudit"
        x-transition.opacity
        class="fixed inset-0 z-50 overflow-y-auto px-4 py-6 sm:px-0"
        style="display: none;"
        wire:key="audit-modal-global"
    >
        <div class="fixed inset-0 bg-gray-500 opacity-75" x-on:click="$wire.close()"></div>
        <div class="relative mb-6 bg-white rounded-lg overflow-hidden shadow-xl sm:w-full sm:max-w-2xl sm:mx-auto" x-on:click.stop>
            <div class="p-6">
                @include('livewire.player-notes.partials.note-audit.modal-header')

                @if(empty($timelineEntries))
                    @include('livewire.player-notes.partials.note-audit.empty-state')
                @else
                    @include('livewire.player-notes.partials.note-audit.timeline')
                @endif

                @include('livewire.player-notes.partials.note-audit.modal-footer')
            </div>
        </div>
    </div>
</div>
