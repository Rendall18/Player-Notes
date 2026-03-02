@if($item['event'] === 'updated' && !empty($item['field_changes']))
    <div class="mt-3 text-xs space-y-2">
        @foreach($item['field_changes'] as $change)
            <div class="bg-gray-50 rounded-lg p-2.5 border border-gray-100">
                <p class="font-semibold text-gray-500 mb-1.5 text-[11px] uppercase tracking-wide">{{ $change['label'] }}</p>
                <div class="space-y-1.5">
                    <div class="flex items-start gap-2">
                        <span class="font-bold text-rose-400 text-[10px] uppercase tracking-wide flex-shrink-0 mt-0.5 w-9">Antes</span>
                        <p class="text-rose-500 line-through leading-relaxed break-words whitespace-pre-wrap">{{ $change['old'] }}</p>
                    </div>
                    <div class="flex items-start gap-2">
                        <span class="font-bold text-emerald-500 text-[10px] uppercase tracking-wide flex-shrink-0 mt-0.5 w-9">Ahora</span>
                        <p class="text-emerald-700 font-medium leading-relaxed break-words whitespace-pre-wrap">{{ $change['new'] }}</p>
                    </div>
                </div>
            </div>
        @endforeach
    </div>
@elseif($item['event'] === 'created' && !empty($item['created_fields']))
    <div class="mt-3 text-xs space-y-1.5">
        @foreach($item['created_fields'] as $field)
            <div class="bg-gray-50 rounded-lg p-2 border border-gray-100">
                <p class="font-semibold text-gray-500 mb-1 text-[11px] uppercase tracking-wide">{{ $field['label'] }}</p>
                <p class="text-gray-700 leading-relaxed break-words whitespace-pre-wrap">{{ $field['value'] }}</p>
            </div>
        @endforeach
    </div>
@endif
