<div class="mt-8 flex justify-end gap-3 px-1">
    <x-secondary-button wire:click="cancelEdit">
        Cancelar
    </x-secondary-button>
    <x-primary-button wire:click="saveEdit" wire:loading.attr="disabled" wire:target="saveEdit">
        <span wire:loading.remove wire:target="saveEdit">Guardar Cambios</span>
        <span wire:loading wire:target="saveEdit">Guardando...</span>
    </x-primary-button>
</div>
