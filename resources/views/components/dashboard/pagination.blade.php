@props(['paginator'])

@if ($paginator->hasPages())
    <nav aria-label="{{ __('dashboard.pagination') }}" data-i18n-aria-label="pagination" class="flex flex-col gap-3 border-t border-slate-200 px-4 py-4 dark:border-slate-800 sm:flex-row sm:items-center sm:justify-between">
        <p class="text-sm text-slate-500 dark:text-slate-400">
            <span data-i18n="showing">{{ __('dashboard.showing') }}</span> {{ $paginator->firstItem() }}–{{ $paginator->lastItem() }} <span data-i18n="of">{{ __('dashboard.of') }}</span> {{ $paginator->total() }} <span data-i18n="members">{{ __('dashboard.members') }}</span>
        </p>
        <div class="flex items-center gap-1">
            @if ($paginator->onFirstPage())
                <span class="rounded-lg px-3 py-2 text-sm text-slate-300 dark:text-slate-600">‹</span>
            @else
                <a href="{{ $paginator->previousPageUrl() }}" rel="prev" aria-label="{{ __('dashboard.previous_page') }}" data-i18n-aria-label="previous_page" class="rounded-lg px-3 py-2 text-sm text-slate-600 hover:bg-slate-100 dark:text-slate-300 dark:hover:bg-slate-800">‹</a>
            @endif

            @foreach ($paginator->getUrlRange(max(1, $paginator->currentPage() - 2), min($paginator->lastPage(), $paginator->currentPage() + 2)) as $page => $url)
                @if ($page === $paginator->currentPage())
                    <span aria-current="page" class="rounded-lg bg-teal-700 px-3 py-2 text-sm font-semibold text-white">{{ $page }}</span>
                @else
                    <a href="{{ $url }}" class="rounded-lg px-3 py-2 text-sm text-slate-600 hover:bg-slate-100 dark:text-slate-300 dark:hover:bg-slate-800">{{ $page }}</a>
                @endif
            @endforeach

            @if ($paginator->hasMorePages())
                <a href="{{ $paginator->nextPageUrl() }}" rel="next" aria-label="{{ __('dashboard.next_page') }}" data-i18n-aria-label="next_page" class="rounded-lg px-3 py-2 text-sm text-slate-600 hover:bg-slate-100 dark:text-slate-300 dark:hover:bg-slate-800">›</a>
            @else
                <span class="rounded-lg px-3 py-2 text-sm text-slate-300 dark:text-slate-600">›</span>
            @endif
        </div>
    </nav>
@endif
