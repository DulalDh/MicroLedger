@props([
    'title',
    'titleKey',
    'cancelLabel',
    'cancelKey',
    'confirmLabel',
    'confirmKey',
])

<dialog
    data-confirmation-dialog
    role="alertdialog"
    aria-modal="true"
    aria-labelledby="confirmation-dialog-title"
    aria-describedby="confirmation-dialog-message"
    class="m-auto w-[calc(100%-2rem)] max-w-md overflow-hidden rounded-3xl border border-slate-200 bg-white p-0 text-slate-900 shadow-2xl outline-none backdrop:bg-slate-950/50 backdrop:backdrop-blur-sm dark:border-slate-700 dark:bg-slate-900 dark:text-white"
>
    <div class="p-6 sm:p-7">
        <div class="mb-5 grid size-12 place-items-center rounded-2xl bg-teal-50 text-teal-700 ring-1 ring-inset ring-teal-100 dark:bg-teal-950/60 dark:text-teal-300 dark:ring-teal-900/70">
            <svg class="size-6" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" aria-hidden="true">
                <path stroke-linecap="round" stroke-linejoin="round" d="M12 9v3m0 4h.01M10.3 3.86 1.82 18a2 2 0 0 0 1.71 3h16.94a2 2 0 0 0 1.71-3L13.7 3.86a2 2 0 0 0-3.4 0Z"></path>
            </svg>
        </div>

        <h2 id="confirmation-dialog-title" data-i18n="{{ $titleKey }}" class="text-lg font-bold tracking-tight text-slate-950 dark:text-white">{{ $title }}</h2>
        <p id="confirmation-dialog-message" data-confirmation-message class="mt-2 text-sm leading-6 text-slate-600 dark:text-slate-300"></p>

        <div class="mt-7 flex flex-col-reverse gap-3 sm:flex-row sm:justify-end">
            <button type="button" data-confirmation-cancel data-i18n="{{ $cancelKey }}" class="inline-flex min-h-10 items-center justify-center rounded-xl border border-slate-200 bg-white px-4 py-2 text-sm font-semibold text-slate-700 transition hover:bg-slate-50 focus:outline-none focus-visible:ring-2 focus-visible:ring-teal-600 focus-visible:ring-offset-2 dark:border-slate-700 dark:bg-slate-800 dark:text-slate-200 dark:hover:bg-slate-700 dark:focus-visible:ring-offset-slate-900">{{ $cancelLabel }}</button>
            <button type="button" data-confirmation-accept data-i18n="{{ $confirmKey }}" class="inline-flex min-h-10 items-center justify-center rounded-xl bg-teal-700 px-4 py-2 text-sm font-semibold text-white shadow-sm transition hover:bg-teal-800 focus:outline-none focus-visible:ring-2 focus-visible:ring-teal-600 focus-visible:ring-offset-2 active:scale-[0.98] dark:focus-visible:ring-offset-slate-900">{{ $confirmLabel }}</button>
        </div>
    </div>
</dialog>
