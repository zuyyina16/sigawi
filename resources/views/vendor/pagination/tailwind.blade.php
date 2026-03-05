@if ($paginator->hasPages())
    <nav role="navigation" aria-label="{{ __('Pagination Navigation') }}" class="w-full">
        
        {{-- Mobile View --}}
        <div class="flex items-center justify-between gap-2 sm:hidden">
            @if ($paginator->onFirstPage())
                <span class="flex-1 inline-flex items-center justify-center px-4 py-3 text-sm font-medium text-gray-400 bg-white border border-gray-200 cursor-not-allowed rounded-xl shadow-sm">
                    <svg class="w-5 h-5 mr-1.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7" />
                    </svg>
                    {!! __('pagination.previous') !!}
                </span>
            @else
                <a href="{{ $paginator->previousPageUrl() }}" rel="prev" class="flex-1 inline-flex items-center justify-center px-4 py-3 text-sm font-medium text-gray-600 bg-white border border-gray-200 rounded-xl shadow-sm hover:shadow-md hover:border-gray-300 hover:text-gray-900 active:bg-gray-50 transition-all duration-150">
                    <svg class="w-5 h-5 mr-1.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7" />
                    </svg>
                    {!! __('pagination.previous') !!}
                </a>
            @endif

            @if ($paginator->hasMorePages())
                <a href="{{ $paginator->nextPageUrl() }}" rel="next" class="flex-1 inline-flex items-center justify-center px-4 py-3 text-sm font-medium text-gray-600 bg-white border border-gray-200 rounded-xl shadow-sm hover:shadow-md hover:border-gray-300 hover:text-gray-900 active:bg-gray-50 transition-all duration-150">
                    {!! __('pagination.next') !!}
                    <svg class="w-5 h-5 ml-1.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7" />
                    </svg>
                </a>
            @else
                <span class="flex-1 inline-flex items-center justify-center px-4 py-3 text-sm font-medium text-gray-400 bg-white border border-gray-200 cursor-not-allowed rounded-xl shadow-sm">
                    {!! __('pagination.next') !!}
                    <svg class="w-5 h-5 ml-1.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7" />
                    </svg>
                </span>
            @endif
        </div>

        {{-- Desktop View --}}
        <div class="hidden sm:flex sm:items-center sm:justify-between">
            {{-- Info Text --}}
            <div>
                <p class="text-sm text-gray-500">
                    {!! __('Showing') !!}
                    @if ($paginator->firstItem())
                        <span class="font-medium text-gray-700">{{ $paginator->firstItem() }}</span>
                        {!! __('to') !!}
                        <span class="font-medium text-gray-700">{{ $paginator->lastItem() }}</span>
                    @else
                        <span class="font-medium text-gray-700">{{ $paginator->count() }}</span>
                    @endif
                    {!! __('of') !!}
                    <span class="font-medium text-gray-700">{{ $paginator->total() }}</span>
                    {!! __('results') !!}
                </p>
            </div>

            {{-- Pagination --}}
            <div class="flex items-center gap-2">
                {{-- Previous --}}
                @if ($paginator->onFirstPage())
                    <span class="inline-flex items-center justify-center w-10 h-10 text-gray-300 bg-white border border-gray-200 cursor-not-allowed rounded-xl shadow-sm">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7" />
                        </svg>
                    </span>
                @else
                    <a href="{{ $paginator->previousPageUrl() }}" rel="prev" class="inline-flex items-center justify-center w-10 h-10 text-gray-500 bg-white border border-gray-200 rounded-xl shadow-sm hover:shadow-md hover:border-gray-300 hover:text-gray-700 active:bg-gray-50 transition-all duration-150">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7" />
                        </svg>
                    </a>
                @endif

                {{-- Page Numbers with smart handling --}}
                @php
                    $current = $paginator->currentPage();
                    $last = $paginator->lastPage();
                    $start = max(1, $current - 2);
                    $end = min($last, $current + 2);
                    
                    if ($current <= 3) $end = min(5, $last);
                    if ($current >= $last - 2) $start = max(1, $last - 4);
                @endphp

                {{-- First page + dots --}}
                @if($start > 1)
                    <a href="{{ $paginator->url(1) }}" class="inline-flex items-center justify-center min-w-[2.5rem] h-10 px-3 text-sm font-medium text-gray-500 bg-white border border-gray-200 rounded-xl shadow-sm hover:shadow-md hover:border-gray-300 hover:text-gray-700 active:bg-gray-50 transition-all duration-150">
                        1
                    </a>
                    @if($start > 2)
                        <span class="inline-flex items-center justify-center w-10 h-10 text-sm text-gray-400">
                            ...
                        </span>
                    @endif
                @endif

                {{-- Page range --}}
                @foreach(range($start, $end) as $page)
                    @if($page == $current)
                        <span class="inline-flex items-center justify-center min-w-[2.5rem] h-10 px-3 text-sm font-semibold text-blue-600 bg-blue-50 border border-blue-200 rounded-xl shadow-sm">
                            {{ $page }}
                        </span>
                    @else
                        <a href="{{ $paginator->url($page) }}" class="inline-flex items-center justify-center min-w-[2.5rem] h-10 px-3 text-sm font-medium text-gray-500 bg-white border border-gray-200 rounded-xl shadow-sm hover:shadow-md hover:border-gray-300 hover:text-gray-700 active:bg-gray-50 transition-all duration-150">
                            {{ $page }}
                        </a>
                    @endif
                @endforeach

                {{-- Last page + dots --}}
                @if($end < $last)
                    @if($end < $last - 1)
                        <span class="inline-flex items-center justify-center w-10 h-10 text-sm text-gray-400">
                            ...
                        </span>
                    @endif
                    <a href="{{ $paginator->url($last) }}" class="inline-flex items-center justify-center min-w-[2.5rem] h-10 px-3 text-sm font-medium text-gray-500 bg-white border border-gray-200 rounded-xl shadow-sm hover:shadow-md hover:border-gray-300 hover:text-gray-700 active:bg-gray-50 transition-all duration-150">
                        {{ $last }}
                    </a>
                @endif

                {{-- Next --}}
                @if ($paginator->hasMorePages())
                    <a href="{{ $paginator->nextPageUrl() }}" rel="next" class="inline-flex items-center justify-center w-10 h-10 text-gray-500 bg-white border border-gray-200 rounded-xl shadow-sm hover:shadow-md hover:border-gray-300 hover:text-gray-700 active:bg-gray-50 transition-all duration-150">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7" />
                        </svg>
                    </a>
                @else
                    <span class="inline-flex items-center justify-center w-10 h-10 text-gray-300 bg-white border border-gray-200 cursor-not-allowed rounded-xl shadow-sm">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7" />
                        </svg>
                    </span>
                @endif
            </div>

            {{-- Simple jump to page untuk 100+ halaman --}}
            @if($paginator->lastPage() > 10)
                <div class="flex items-center gap-2">
                    <span class="text-sm text-gray-300">|</span>
                    <div class="flex items-center gap-1.5">
                        <span class="text-xs text-gray-400">Go to</span>
                        <input type="number" 
                            min="1" 
                            max="{{ $paginator->lastPage() }}" 
                            value="{{ $paginator->currentPage() }}" 
                            class="w-16 h-8 text-xs text-center text-gray-600 bg-white border border-gray-200 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500/20 focus:border-blue-200 [appearance:textfield] [&::-webkit-outer-spin-button]:appearance-none [&::-webkit-inner-spin-button]:appearance-none"
                            onchange="window.location.href = '{{ $paginator->url(1) }}'.replace(/page=1/, 'page=' + this.value)">
                        <span class="text-xs text-gray-400">/{{ $paginator->lastPage() }}</span>
                    </div>
                </div>
            @endif
        </div>
    </nav>
@endif