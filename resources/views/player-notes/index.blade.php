<x-app-layout>
    <x-slot name="header">
        <div class="flex items-center justify-between">
            <h2 class="font-semibold text-xl text-gray-800 leading-tight">
                Notas del Jugador: {{ $player->name }}
            </h2>
            
            <a    href="{{ route('players.index') }}"
                class="text-sm text-indigo-600 hover:text-indigo-800 border border-indigo-300 px-3 py-1.5 rounded-md hover:bg-indigo-50"
            >
                ← Volver
            </a>
        </div>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8 space-y-6">

            @livewire('player-notes.note-form', ['playerId' => $player->id], key('note-form-'.$player->id))

            @livewire('player-notes.note-list', ['playerId' => $player->id], key('note-list-'.$player->id))

        </div>
    </div>
</x-app-layout>