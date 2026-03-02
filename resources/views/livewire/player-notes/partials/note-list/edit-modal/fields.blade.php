<div>
    <label class="block text-sm font-medium text-gray-700 mb-1">Contenido</label>
    <textarea wire:model="editForm.content" rows="4" maxlength="1000"
        class="w-full border-gray-300 rounded-lg shadow-sm focus:ring-2 focus:ring-indigo-500 @error('editForm.content') border-rose-500 @enderror"></textarea>
    @error('editForm.content')
        <p class="text-rose-500 text-xs mt-1 font-medium">{{ $message }}</p>
    @enderror
</div>

<div class="grid grid-cols-2 gap-4">
    <div>
        <label class="block text-sm font-medium text-gray-700 mb-1 text-gray-500">Categoría</label>
        <select wire:model="editForm.categoryId"
            class="w-full border-gray-200 rounded-lg shadow-sm text-sm focus:ring-indigo-500">
            <option value="">Sin categoría</option>
            @foreach($categories as $category)
                <option value="{{ $category->id }}">{{ $category->name }}</option>
            @endforeach
        </select>
    </div>
    <div>
        <label class="block text-sm font-medium text-gray-700 mb-1 text-gray-500">Prioridad</label>
        <select wire:model="editForm.priority"
            class="w-full border-gray-200 rounded-lg shadow-sm text-sm focus:ring-indigo-500">
            <option value="normal">Normal</option>
            <option value="high">Alta</option>
            <option value="critical">Crítica</option>
        </select>
    </div>
</div>

@can('viewConfidential', \App\Models\PlayerNote::class)
    <div class="flex items-center pt-2">
        <label class="inline-flex items-center cursor-pointer">
            <input type="checkbox" wire:model="editForm.isConfidential"
                class="rounded border-gray-300 text-indigo-600 focus:ring-indigo-500 h-4 w-4">
            <span class="ml-2 text-sm text-gray-700">Nota confidencial</span>
        </label>
    </div>
@endcan
