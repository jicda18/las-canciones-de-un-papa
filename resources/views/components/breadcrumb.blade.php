@props(['items' => []])

@if (count($items) > 0)
    <nav aria-label="Breadcrumb" class="mb-8">
        <ol class="flex items-center flex-wrap gap-1 text-sm md:text-base">
            @foreach ($items as $index => $item)
                <li class="flex items-center gap-1">
                    @if (isset($item['href']))
                        <a
                            href="{{ $item['href'] }}"
                            class="inline-flex items-center gap-2 px-3 py-1.5 rounded-lg text-forest-600 dark:text-[#c5bfb5] hover:text-[#E67E22] dark:hover:text-[#E67E22] hover:bg-white/40 dark:hover:bg-white/10 transition-all duration-200 ease-out"
                        >
                            @if (!empty($item['icon']))
                                <svg class="w-4 h-4 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    {!! $item['icon'] !!}
                                </svg>
                            @endif
                            <span>{{ $item['label'] }}</span>
                        </a>
                    @else
                        <span class="inline-flex items-center gap-2 px-3 py-1.5 rounded-lg font-semibold text-[#E67E22]">
                            @if (!empty($item['icon']))
                                <svg class="w-4 h-4 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    {!! $item['icon'] !!}
                                </svg>
                            @endif
                            {{ $item['label'] }}
                        </span>
                    @endif

                    @if ($index < count($items) - 1)
                        <svg class="w-4 h-4 text-forest-400 dark:text-[#8b8580] mx-1 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M9 5l7 7-7 7" />
                        </svg>
                    @endif
                </li>
            @endforeach
        </ol>
    </nav>
@endif
