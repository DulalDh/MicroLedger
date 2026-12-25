@props(['title', 'description', 'titleKey' => null, 'descriptionKey' => null])

<div class="mb-6 flex flex-col gap-3 sm:flex-row sm:items-end sm:justify-between">
    <div>
        <h1 @if ($titleKey) data-i18n="{{ $titleKey }}" @endif class="text-2xl font-bold tracking-tight text-slate-950 dark:text-white sm:text-3xl">{{ $title }}</h1>
        <p @if ($descriptionKey) data-i18n="{{ $descriptionKey }}" @endif class="mt-2 max-w-2xl text-sm leading-6 text-slate-500 dark:text-slate-400">{{ $description }}</p>
    </div>
    {{ $slot }}
</div>
