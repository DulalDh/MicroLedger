<header class="border-b border-slate-200 bg-white dark:border-slate-800 dark:bg-slate-900">
    <div class="flex min-h-14 flex-wrap items-center justify-between gap-3 px-4 py-2 sm:px-6 lg:px-8">
        <div class="flex items-center gap-3">
            <button
                type="button"
                data-sidebar-toggle
                aria-expanded="true"
                aria-label="{{ __('dashboard.collapse_sidebar') }}"
                data-i18n-aria-label="collapse_sidebar"
                title="{{ __('dashboard.collapse_sidebar') }}"
                data-i18n-title="collapse_sidebar"
                class="hidden size-9 place-items-center rounded-lg border border-slate-200 text-lg text-slate-600 transition hover:bg-slate-100 focus:outline-none focus:ring-2 focus:ring-teal-600 dark:border-slate-700 dark:text-slate-300 dark:hover:bg-slate-800 lg:grid"
            >
                <span data-sidebar-toggle-icon aria-hidden="true">«</span>
            </button>
            <div>
                <p class="text-[10px] font-semibold uppercase tracking-[0.14em] text-slate-400" data-i18n="workspace">{{ __('dashboard.workspace') }}</p>
                <p class="text-xs font-semibold text-slate-700 dark:text-slate-200" data-dashboard-date="{{ now()->toDateString() }}">{{ now()->translatedFormat('d M Y') }}</p>
            </div>
        </div>

        <div class="flex items-center gap-2">
            <div class="inline-flex items-center rounded-lg border border-slate-200 bg-slate-50 p-0.5 dark:border-slate-700 dark:bg-slate-800" role="group" aria-label="{{ __('dashboard.language') }}" data-i18n-aria-label="language">
                <button
                    type="button"
                    data-locale="bn"
                    class="dashboard-locale-button rounded-md px-2.5 py-1.5 text-xs font-semibold transition {{ app()->getLocale() === 'bn' ? 'is-selected' : '' }}"
                    aria-label="বাংলা"
                    data-i18n-aria-label="bangla"
                    aria-pressed="{{ app()->getLocale() === 'bn' ? 'true' : 'false' }}"
                >বাং</button>
                <button
                    type="button"
                    data-locale="en"
                    class="dashboard-locale-button rounded-md px-2.5 py-1.5 text-xs font-semibold transition"
                    aria-label="English"
                    data-i18n-aria-label="english"
                    aria-pressed="{{ app()->getLocale() === 'en' ? 'true' : 'false' }}"
                >EN</button>
            </div>

            <button
                type="button"
                data-theme-toggle
                aria-label="{{ __('dashboard.switch_theme_to_dark') }}"
                data-i18n-aria-label="switch_theme_to_dark"
                title="{{ __('dashboard.switch_theme_to_dark') }}"
                data-i18n-title="switch_theme_to_dark"
                aria-pressed="{{ session('theme', 'light') === 'dark' ? 'true' : 'false' }}"
                class="grid size-9 place-items-center rounded-lg border border-slate-200 text-slate-600 transition hover:bg-slate-100 focus:outline-none focus:ring-2 focus:ring-teal-600 dark:border-slate-700 dark:text-slate-300 dark:hover:bg-slate-800"
            >
                <svg data-theme-icon="light" class="size-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" aria-hidden="true">
                    <circle cx="12" cy="12" r="4"></circle><path stroke-linecap="round" d="M12 2v2m0 16v2M4.93 4.93l1.41 1.41m11.32 11.32 1.41 1.41M2 12h2m16 0h2M4.93 19.07l1.41-1.41M17.66 6.34l1.41-1.41"></path>
                </svg>
                <svg data-theme-icon="dark" class="hidden size-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" aria-hidden="true">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M20.2 15.1A8.5 8.5 0 0 1 8.9 3.8 8.5 8.5 0 1 0 20.2 15.1Z"></path>
                </svg>
            </button>
        </div>
    </div>
</header>
