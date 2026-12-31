@php
    $menuItems = [
        ['label' => 'dashboard.dashboard', 'route' => 'dashboard', 'symbol' => '⌂'],
        ['label' => 'dashboard.members', 'route' => 'members.index', 'symbol' => '♙'],
        ['label' => 'dashboard.loans', 'route' => null, 'symbol' => '৳'],
        ['label' => 'dashboard.savings', 'route' => null, 'symbol' => '◉'],
        ['label' => 'dashboard.installments', 'route' => null, 'symbol' => '↻'],
        ['label' => 'dashboard.transactions', 'route' => null, 'symbol' => '⇄'],
        ['label' => 'dashboard.reports', 'route' => null, 'symbol' => '▤'],
        ['label' => 'dashboard.settings', 'route' => null, 'symbol' => '⚙'],
    ];
@endphp

<aside class="dashboard-sidebar border-b border-slate-200 bg-white dark:border-slate-800 dark:bg-slate-900 lg:border-b-0 lg:border-r">
    <div class="dashboard-sidebar-brand flex items-center gap-3 px-5 py-4 lg:px-6 lg:py-6">
        <span class="grid size-10 place-items-center rounded-xl bg-teal-700 text-lg font-bold text-white">M</span>
        <div class="dashboard-brand-copy min-w-0">
            <p class="truncate text-lg font-bold tracking-tight" data-i18n="brand">{{ __('dashboard.brand') }}</p>
            <p class="truncate text-xs text-slate-500 dark:text-slate-400" data-i18n="workspace">{{ __('dashboard.workspace') }}</p>
        </div>
    </div>

    <nav aria-label="{{ __('dashboard.navigation') }}" data-i18n-aria-label="navigation" class="dashboard-sidebar-nav flex flex-wrap gap-1 px-3 pb-3 lg:flex-col lg:flex-nowrap lg:px-3 lg:pb-6">
        @foreach ($menuItems as $item)
            @php
                $isActive = $item['route'] !== null && (
                    request()->routeIs($item['route'])
                    || ($item['route'] === 'members.index' && request()->routeIs('members.*'))
                );
            @endphp
            @if ($item['route'] !== null)
                <a
                    href="{{ route($item['route']) }}"
                    @if ($isActive) aria-current="page" @endif
                    aria-label="{{ __($item['label']) }}"
                    data-tooltip="{{ __($item['label']) }}"
                    data-i18n-aria-label="{{ str_replace('dashboard.', '', $item['label']) }}"
                    data-i18n-tooltip="{{ str_replace('dashboard.', '', $item['label']) }}"
                    class="dashboard-nav-link relative flex shrink-0 items-center gap-3 rounded-xl px-3 py-2.5 text-sm font-medium transition {{ $isActive ? 'bg-teal-700 text-white shadow-sm' : 'text-slate-600 hover:bg-slate-100 hover:text-slate-950 dark:text-slate-300 dark:hover:bg-slate-800 dark:hover:text-white' }}"
                >
                    <span aria-hidden="true" class="grid size-5 place-items-center text-base leading-none">{{ $item['symbol'] }}</span>
                    <span class="dashboard-sidebar-label" data-i18n="{{ str_replace('dashboard.', '', $item['label']) }}">{{ __($item['label']) }}</span>
                </a>
            @else
                <span
                    aria-disabled="true"
                    title="{{ __($item['label']) }}"
                    data-i18n-title="{{ str_replace('dashboard.', '', $item['label']) }}"
                    aria-label="{{ __($item['label']) }}"
                    data-tooltip="{{ __($item['label']) }}"
                    data-i18n-aria-label="{{ str_replace('dashboard.', '', $item['label']) }}"
                    data-i18n-tooltip="{{ str_replace('dashboard.', '', $item['label']) }}"
                    tabindex="0"
                    class="dashboard-nav-link relative flex shrink-0 cursor-not-allowed items-center gap-3 rounded-xl px-3 py-2.5 text-sm font-medium text-slate-400 dark:text-slate-500"
                >
                    <span aria-hidden="true" class="grid size-5 place-items-center text-base leading-none">{{ $item['symbol'] }}</span>
                    <span class="dashboard-sidebar-label" data-i18n="{{ str_replace('dashboard.', '', $item['label']) }}">{{ __($item['label']) }}</span>
                    <span class="dashboard-sidebar-label hidden rounded-full bg-slate-100 px-2 py-0.5 text-[10px] font-semibold uppercase tracking-wide text-slate-500 dark:bg-slate-800 dark:text-slate-400 lg:inline" data-i18n="soon">{{ __('dashboard.soon') }}</span>
                </span>
            @endif
        @endforeach
    </nav>
</aside>
