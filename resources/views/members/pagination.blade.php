@if ($paginator->hasPages())
    <nav class="border-t border-slate-200 px-4 py-3 dark:border-slate-800" aria-label="{{ __('dashboard.pagination_navigation') }}" data-i18n-aria-label="pagination_navigation">
        <div class="flex flex-col gap-3 sm:flex-row sm:items-center sm:justify-between">
            <p class="text-xs text-slate-500 dark:text-slate-400">
                <span data-i18n="showing">{{ __('dashboard.showing') }}</span>
                <span class="font-semibold text-slate-700 dark:text-slate-200">{{ $paginator->firstItem() }}</span>
                <span data-i18n="to">{{ __('dashboard.to') }}</span>
                <span class="font-semibold text-slate-700 dark:text-slate-200">{{ $paginator->lastItem() }}</span>
                <span data-i18n="of">{{ __('dashboard.of') }}</span>
                <span class="font-semibold text-slate-700 dark:text-slate-200">{{ $paginator->total() }}</span>
                <span data-i18n="results">{{ __('dashboard.results') }}</span>
            </p>

            <div class="flex flex-wrap items-center justify-end gap-1">
                @if ($paginator->onFirstPage())
                    <span aria-disabled="true" class="inline-flex size-9 cursor-not-allowed items-center justify-center rounded-lg border border-slate-200 text-slate-300 dark:border-slate-700 dark:text-slate-600" aria-label="{{ __('dashboard.previous') }}" data-i18n-aria-label="previous">
                        <svg class="size-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true">
                            <path stroke-linecap="round" stroke-linejoin="round" d="m15 18-6-6 6-6"></path>
                        </svg>
                    </span>
                @else
                    <a href="{{ $paginator->previousPageUrl() }}" rel="prev" class="inline-flex size-9 items-center justify-center rounded-lg border border-slate-200 bg-white text-slate-600 transition hover:border-teal-300 hover:bg-teal-50 hover:text-teal-700 focus:outline-none focus-visible:ring-2 focus-visible:ring-teal-600 dark:border-slate-700 dark:bg-slate-900 dark:text-slate-300 dark:hover:border-teal-800 dark:hover:bg-teal-950/40 dark:hover:text-teal-300" aria-label="{{ __('dashboard.previous') }}" data-i18n-aria-label="previous">
                        <svg class="size-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true">
                            <path stroke-linecap="round" stroke-linejoin="round" d="m15 18-6-6 6-6"></path>
                        </svg>
                    </a>
                @endif

                @foreach ($elements as $element)
                    @if (is_string($element))
                        <span aria-disabled="true" class="inline-flex size-9 items-center justify-center text-sm text-slate-400">{{ $element }}</span>
                    @endif

                    @if (is_array($element))
                        @foreach ($element as $page => $url)
                            @if ($page == $paginator->currentPage())
                                <span aria-current="page" class="inline-flex size-9 items-center justify-center rounded-lg border border-teal-700 bg-teal-700 text-sm font-semibold text-white shadow-sm">{{ $page }}</span>
                            @else
                                <a href="{{ $url }}" class="inline-flex size-9 items-center justify-center rounded-lg border border-slate-200 bg-white text-sm font-medium text-slate-600 transition hover:border-teal-300 hover:bg-teal-50 hover:text-teal-700 focus:outline-none focus-visible:ring-2 focus-visible:ring-teal-600 dark:border-slate-700 dark:bg-slate-900 dark:text-slate-300 dark:hover:border-teal-800 dark:hover:bg-teal-950/40 dark:hover:text-teal-300" aria-label="{{ __('dashboard.go_to_page', ['page' => $page]) }}">{{ $page }}</a>
                            @endif
                        @endforeach
                    @endif
                @endforeach

                @if ($paginator->hasMorePages())
                    <a href="{{ $paginator->nextPageUrl() }}" rel="next" class="inline-flex size-9 items-center justify-center rounded-lg border border-slate-200 bg-white text-slate-600 transition hover:border-teal-300 hover:bg-teal-50 hover:text-teal-700 focus:outline-none focus-visible:ring-2 focus-visible:ring-teal-600 dark:border-slate-700 dark:bg-slate-900 dark:text-slate-300 dark:hover:border-teal-800 dark:hover:bg-teal-950/40 dark:hover:text-teal-300" aria-label="{{ __('dashboard.next') }}" data-i18n-aria-label="next">
                        <svg class="size-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true">
                            <path stroke-linecap="round" stroke-linejoin="round" d="m9 18 6-6-6-6"></path>
                        </svg>
                    </a>
                @else
                    <span aria-disabled="true" class="inline-flex size-9 cursor-not-allowed items-center justify-center rounded-lg border border-slate-200 text-slate-300 dark:border-slate-700 dark:text-slate-600" aria-label="{{ __('dashboard.next') }}" data-i18n-aria-label="next">
                        <svg class="size-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true">
                            <path stroke-linecap="round" stroke-linejoin="round" d="m9 18 6-6-6-6"></path>
                        </svg>
                    </span>
                @endif
            </div>
        </div>
    </nav>
@endif
