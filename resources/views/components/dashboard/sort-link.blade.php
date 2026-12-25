@props(['column', 'label', 'sort', 'direction', 'labelKey' => null])

@php
    $nextDirection = $sort === $column && $direction === 'asc' ? 'desc' : 'asc';
@endphp

<a
    href="{{ request()->fullUrlWithQuery(['sort' => $column, 'direction' => $nextDirection, 'page' => 1]) }}"
    class="inline-flex items-center gap-1.5 hover:text-teal-700 dark:hover:text-teal-300"
>
    <span @if ($labelKey) data-i18n="{{ $labelKey }}" @endif>{{ $label }}</span>
    @if ($sort === $column)
        <span aria-label="{{ $direction === 'asc' ? 'Ascending' : 'Descending' }}">{{ $direction === 'asc' ? '↑' : '↓' }}</span>
    @else
        <span aria-hidden="true" class="text-slate-300 dark:text-slate-600">↕</span>
    @endif
</a>
