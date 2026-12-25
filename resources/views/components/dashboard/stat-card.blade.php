@props(['label', 'value', 'detail', 'symbol', 'labelKey' => null, 'detailKey' => null])

<section class="rounded-2xl border border-slate-200 bg-white p-5 shadow-sm dark:border-slate-800 dark:bg-slate-900">
    <div class="flex items-start justify-between gap-3">
        <div>
            <p @if ($labelKey) data-i18n="{{ $labelKey }}" @endif class="text-sm font-medium text-slate-500 dark:text-slate-400">{{ $label }}</p>
            <p class="mt-3 text-3xl font-bold tracking-tight text-slate-950 dark:text-white">{{ $value }}</p>
        </div>
        <span aria-hidden="true" class="grid size-10 place-items-center rounded-xl bg-teal-50 text-lg font-bold text-teal-700 dark:bg-teal-950 dark:text-teal-300">{{ $symbol }}</span>
    </div>
    <p @if ($detailKey) data-i18n="{{ $detailKey }}" @endif class="mt-3 text-xs text-slate-500 dark:text-slate-400">{{ $detail }}</p>
</section>
