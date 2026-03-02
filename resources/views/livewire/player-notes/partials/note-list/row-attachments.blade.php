@if(!empty($note->attachments_view))
    <div class="mt-2 flex flex-wrap gap-2">
        @foreach($note->attachments_view as $attachment)
            @if($attachment['is_image'])
                <a href="{{ $attachment['url'] }}" target="_blank"
                    class="flex items-center gap-2 bg-gray-50 border border-gray-200 rounded-lg px-2 py-1.5 text-xs text-gray-600 hover:border-indigo-300 hover:bg-indigo-50 hover:text-indigo-700 transition-all duration-200 max-w-[190px]"
                    title="{{ $attachment['name'] }}">
                    <div class="relative flex-shrink-0">
                        <img
                            src="{{ $attachment['thumbnail_url'] }}"
                            alt="{{ $attachment['name'] }}"
                            class="w-10 h-10 object-cover rounded-md border border-gray-200"
                            onerror="this.classList.add('hidden'); this.nextElementSibling.classList.remove('hidden');"
                        >
                        <span class="hidden flex w-10 h-10 rounded-md border border-gray-200 bg-indigo-50 text-indigo-600 items-center justify-center">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M3 7a2 2 0 012-2h2l1.4-1.4A2 2 0 019.8 3h4.4a2 2 0 011.4.6L17 5h2a2 2 0 012 2v10a2 2 0 01-2 2H5a2 2 0 01-2-2V7z" />
                                <circle cx="12" cy="13" r="3" stroke-width="2" />
                            </svg>
                        </span>
                    </div>
                    <span class="truncate">{{ $attachment['name'] }}</span>
                </a>
            @else
                <a href="{{ $attachment['url'] }}" target="_blank"
                    class="flex items-center gap-1.5 bg-gray-50 border border-gray-200 rounded-lg px-2.5 py-1 text-xs text-gray-600 hover:border-indigo-300 hover:bg-indigo-50 hover:text-indigo-700 transition-all duration-200 max-w-[150px]"
                    title="{{ $attachment['name'] }}">
                    <span class="inline-flex items-center justify-center text-[10px] font-bold bg-gray-100 text-gray-600 border border-gray-200 rounded px-1.5 py-0.5">
                        {{ $attachment['icon_label'] }}
                    </span>
                    <span class="truncate">{{ $attachment['name'] }}</span>
                </a>
            @endif
        @endforeach
    </div>
@endif
