    {{-- Filtros --}}
    <div class="bg-gray-50 rounded-xl p-4 mb-8 border border-gray-100">
        <div class="grid grid-cols-1 md:grid-cols-5 gap-4">
            <div class="md:col-span-1">
                <label class="block text-xs font-semibold text-gray-500 uppercase mb-1.5 ml-1">Buscar contenido</label>
                <div class="relative">
                    <input type="text" wire:model.live.debounce.300ms="search" placeholder="Palabras clave..."
                        class="w-full pl-9 border-gray-200 rounded-lg shadow-sm text-sm focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500 transition-all duration-200">
                    <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                        <svg class="h-4 w-4 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z" />
                        </svg>
                    </div>
                </div>
            </div>
            <div>
                <label class="block text-xs font-semibold text-gray-500 uppercase mb-1.5 ml-1">Prioridad</label>
                <select wire:model.live="filterPriority"
                    class="w-full border-gray-200 rounded-lg shadow-sm text-sm focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500 transition-all duration-200">
                    <option value="">Todas</option>
                    <option value="normal">Normal</option>
                    <option value="high">Alta</option>
                    <option value="critical">Crítica</option>
                </select>
            </div>
            <div>
                <label class="block text-xs font-semibold text-gray-500 uppercase mb-1.5 ml-1">Categoría</label>
                <select wire:model.live="filterCategoryId"
                    class="w-full border-gray-200 rounded-lg shadow-sm text-sm focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500 transition-all duration-200">
                    <option value="">Todas</option>
                    @foreach($categories as $category)
                        <option value="{{ $category->id }}">{{ $category->name }}</option>
                    @endforeach
                </select>
            </div>
            <div>
                <label class="block text-xs font-semibold text-gray-500 uppercase mb-1.5 ml-1">Desde</label>
                <input type="date" wire:model.live="filterDateFrom"
                    class="w-full border-gray-200 rounded-lg shadow-sm text-sm focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500 transition-all duration-200">
            </div>
            <div>
                <label class="block text-xs font-semibold text-gray-500 uppercase mb-1.5 ml-1">Hasta</label>
                <input type="date" wire:model.live="filterDateTo"
                    class="w-full border-gray-200 rounded-lg shadow-sm text-sm focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500 transition-all duration-200">
            </div>
        </div>
    </div>
