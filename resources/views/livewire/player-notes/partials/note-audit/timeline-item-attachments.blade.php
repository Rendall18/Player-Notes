@if(!empty($item['attachments_added']) || !empty($item['attachments_deleted']))
    <div class="mt-3 space-y-2">
        @if(!empty($item['attachments_added']))
            <div class="bg-emerald-50 rounded-lg p-2.5 border border-emerald-100">
                <p class="font-semibold text-emerald-700 mb-1.5 text-[11px] uppercase tracking-wide">
                    Adjuntos agregados
                </p>
                <div class="flex flex-wrap gap-1.5">
                    @foreach($item['attachments_added'] as $file)
                        @if($file['url'])
                            <a
                                href="{{ $file['url'] }}"
                                target="_blank"
                                class="inline-flex items-center gap-2 bg-white border border-emerald-200 rounded-md px-2 py-1 text-xs text-emerald-800 max-w-full hover:bg-emerald-100 hover:border-emerald-300 transition-colors"
                                title="Abrir archivo"
                            >
                                <span class="inline-flex items-center justify-center text-[10px] font-bold bg-emerald-100 text-emerald-700 border border-emerald-200 rounded px-1.5 py-0.5">
                                    {{ $file['type'] }}
                                </span>
                                <span class="truncate max-w-[240px]">{{ $file['name'] }}</span>
                            </a>
                        @else
                            <span class="inline-flex items-center gap-2 bg-white border border-emerald-200 rounded-md px-2 py-1 text-xs text-emerald-800 max-w-full">
                                <span class="inline-flex items-center justify-center text-[10px] font-bold bg-emerald-100 text-emerald-700 border border-emerald-200 rounded px-1.5 py-0.5">
                                    {{ $file['type'] }}
                                </span>
                                <span class="truncate max-w-[240px]">{{ $file['name'] }}</span>
                            </span>
                        @endif
                    @endforeach
                </div>
            </div>
        @endif

        @if(!empty($item['attachments_deleted']))
            <div class="bg-rose-50 rounded-lg p-2.5 border border-rose-100">
                <p class="font-semibold text-rose-700 mb-1.5 text-[11px] uppercase tracking-wide">
                    Adjuntos eliminados
                </p>
                <div class="flex flex-wrap gap-1.5">
                    @foreach($item['attachments_deleted'] as $file)
                        <span
                            class="inline-flex items-center gap-2 bg-white border border-rose-200 rounded-md px-2 py-1 text-xs text-rose-800 max-w-full opacity-90"
                            title="Archivo eliminado: ya no está disponible"
                        >
                            <span class="inline-flex items-center justify-center text-[10px] font-bold bg-rose-100 text-rose-700 border border-rose-200 rounded px-1.5 py-0.5">
                                {{ $file['type'] }}
                            </span>
                            <span class="truncate max-w-[240px]">{{ $file['name'] }}</span>
                        </span>
                    @endforeach
                </div>
            </div>
        @endif
    </div>
@endif
