@extends('layouts.dashboard')

@section('title', __('dashboard.member_management'))
@section('title-key', 'members_title')

@section('content')
    <div class="flex h-full min-h-0 flex-col">
    @if (session('success'))
        <div role="status" aria-live="polite" class="mb-5 flex items-center gap-3 rounded-xl border border-emerald-200 bg-emerald-50 px-4 py-3.5 text-sm text-emerald-800 shadow-sm dark:border-emerald-900/70 dark:bg-emerald-950/40 dark:text-emerald-200">
            <span class="grid size-8 shrink-0 place-items-center rounded-full bg-emerald-100 text-emerald-700 dark:bg-emerald-900/70 dark:text-emerald-300" aria-hidden="true">
                <svg class="size-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true">
                    <path stroke-linecap="round" stroke-linejoin="round" d="m5 12 4 4L19 6"></path>
                </svg>
            </span>
            <div class="min-w-0 flex-1">
                <p class="font-semibold">{{ session('success') }}</p>
            </div>
            <button type="button" data-dismiss-alert aria-label="Dismiss success message" title="Dismiss success message" class="-mr-1 grid size-8 shrink-0 place-items-center rounded-lg text-emerald-700 transition hover:bg-emerald-100 hover:text-emerald-900 focus:outline-none focus:ring-2 focus:ring-emerald-600 focus:ring-offset-2 dark:text-emerald-300 dark:hover:bg-emerald-900/70 dark:hover:text-emerald-100 dark:focus:ring-offset-emerald-950">
                <svg class="size-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M6 6l12 12M18 6 6 18"></path>
                </svg>
            </button>
        </div>
    @endif
<div class="flex flex-row items-center justify-between gap-3">

    {{-- Add Member - Left --}}
    <div class="flex shrink-0 items-end">
        <a href="{{ route('members.create') }}" class="inline-flex items-center gap-2 rounded-lg bg-teal-700 px-4 py-2.5 text-sm font-semibold text-white transition hover:bg-teal-800">
            <svg class="size-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true">
                <path stroke-linecap="round" d="M12 5v14M5 12h14"></path>
            </svg>
            <span data-i18n="add_member">{{ __('dashboard.add_member') }}</span>
        </a>
    </div>

    {{-- Search - Right --}}
    <form action="{{ route('members.index') }}" method="GET" class="flex shrink-0 items-center gap-2" data-member-search-form>
        <select
            name="status"
            aria-label="{{ __('dashboard.filter_members_by_status') }}"
            data-i18n-aria-label="filter_members_by_status"
            data-member-status-filter
            class="h-11 w-36 shrink-0 rounded-xl border border-slate-200 bg-white px-3 text-sm text-slate-700 shadow-sm outline-none transition focus:border-teal-600 focus:ring-4 focus:ring-teal-600/10 dark:border-slate-700 dark:bg-slate-900 dark:text-slate-200"
        >
            <option value="all" data-i18n="all_statuses" @selected(request('status', 'all') === 'all')>{{ __('dashboard.all_statuses') }}</option>
            <option value="active" data-i18n="active" @selected(request('status') === 'active')>{{ __('dashboard.active') }}</option>
            <option value="inactive" data-i18n="inactive" @selected(request('status') === 'inactive')>{{ __('dashboard.inactive') }}</option>
        </select>
        <div class="relative w-96 shrink-0">
            <span class="pointer-events-none absolute bottom-0 left-4 top-0 z-10 flex items-center text-slate-400 dark:text-slate-500" aria-hidden="true">
                <svg class="size-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true">
                <circle cx="11" cy="11" r="7"></circle>
                <path stroke-linecap="round" d="m16 16 4 4"></path>
                </svg>
            </span>
            <input
                type="text"
                name="search"
                id="search"
                value="{{ request('search') }}"
                placeholder="{{ __('dashboard.search_members_placeholder') }}"
                data-i18n-placeholder="search_members_placeholder"
                aria-label="{{ __('dashboard.search_members_aria_label') }}"
                data-i18n-aria-label="search_members_aria_label"
                autocomplete="off"
                aria-controls="members-table"
                data-member-search-input
                class="block w-full min-w-0 appearance-none rounded-xl border border-slate-200 bg-white px-3 py-2.5 pl-12 pr-11 text-sm text-slate-900 shadow-sm outline-none transition placeholder:text-slate-400 hover:border-slate-300 focus:border-teal-600 focus:ring-4 focus:ring-teal-600/10 dark:border-slate-700 dark:bg-slate-900 dark:text-white dark:placeholder:text-slate-500 dark:hover:border-slate-600"
            >
            <span class="absolute right-3.5 top-1/2 hidden -translate-y-1/2 text-teal-600 dark:text-teal-400" data-member-search-spinner role="status" aria-label="Loading members">
                <svg class="size-4 animate-spin" viewBox="0 0 24 24" fill="none" aria-hidden="true">
                    <circle class="opacity-25" cx="12" cy="12" r="9" stroke="currentColor" stroke-width="3"></circle>
                    <path class="opacity-90" fill="currentColor" d="M12 3a9 9 0 0 1 9 9h-3a6 6 0 0 0-6-6V3Z"></path>
                </svg>
            </span>
        </div>
    </form>

</div>
    <section class="relative mt-4 flex min-h-0 flex-1 flex-col overflow-hidden rounded-2xl border border-slate-200 bg-white shadow-sm dark:border-slate-800 dark:bg-slate-900">
        <div class="min-h-0 flex-1 overflow-auto" id="members-table">
            <table class="w-full min-w-[760px] border-separate border-spacing-0 text-left text-sm">
                <thead class="bg-slate-50 text-xs uppercase tracking-wide text-slate-500 dark:bg-slate-950 dark:text-slate-400">
                    <tr>
                        <th scope="col" class="sticky top-0 z-10 bg-slate-50 px-5 py-3.5 font-semibold dark:bg-slate-950" data-i18n="name">{{ __('dashboard.name') }}</th>
                        <th scope="col" class="sticky top-0 z-10 bg-slate-50 px-5 py-3.5 font-semibold dark:bg-slate-950" data-i18n="phone">{{ __('dashboard.phone') }}</th>
                        <th scope="col" class="sticky top-0 z-10 bg-slate-50 px-5 py-3.5 font-semibold dark:bg-slate-950" data-i18n="address">{{ __('dashboard.address') }}</th>
                        <th scope="col" class="sticky top-0 z-10 bg-slate-50 px-5 py-3.5 font-semibold dark:bg-slate-950" data-i18n="status">{{ __('dashboard.status') }}</th>
                        <th scope="col" class="sticky top-0 z-10 bg-slate-50 px-5 py-3.5 font-semibold dark:bg-slate-950" data-i18n="joined">{{ __('dashboard.joined') }}</th>
                        <th scope="col" class="sticky top-0 z-10 bg-slate-50 px-3 py-3.5 text-center font-semibold dark:bg-slate-950" data-i18n="actions">{{ __('dashboard.actions') }}</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100 dark:divide-slate-800">
                    @forelse ($members as $member)
                        @php($isActive = strtolower((string) $member->status) === 'active')
                        <tr class="transition hover:bg-slate-50/80 dark:hover:bg-slate-800/40">
                            <td class="px-5 py-4 font-semibold text-slate-900 dark:text-white">{{ $member->name }}</td>
                            <td class="whitespace-nowrap px-5 py-4 text-slate-600 dark:text-slate-300">{{ $member->phone }}</td>
                            <td class="max-w-xs truncate px-5 py-4 text-slate-500 dark:text-slate-400">{{ $member->address ?: '—' }}</td>
                            <td class="px-5 py-4">
                                <span class="inline-flex items-center gap-1.5 rounded-full px-2.5 py-1 text-xs font-semibold {{ $isActive ? 'bg-emerald-50 text-emerald-700 dark:bg-emerald-950 dark:text-emerald-300' : 'bg-slate-100 text-slate-600 dark:bg-slate-800 dark:text-slate-300' }}">
                                    <span class="size-1.5 rounded-full {{ $isActive ? 'bg-emerald-500' : 'bg-slate-400' }}"></span>
                                    <span data-i18n="{{ $isActive ? 'active' : 'inactive' }}">{{ $isActive ? __('dashboard.active') : __('dashboard.inactive') }}</span>
                                </span>
                            </td>
                            <td class="whitespace-nowrap px-5 py-4 text-slate-500 dark:text-slate-400">{{ $member->created_at?->translatedFormat('d M Y') ?? '—' }}</td>
                
                            <td class="px-3 py-4">
                                <div class="flex items-center justify-center gap-1.5">

                                    {{-- View Member --}}
                                    <a
                                        href="{{ route('members.show', ['id' => $member->id]) }}"
                                        aria-label="{{ __('dashboard.view') }}"
                                        data-i18n-aria-label="view"
                                        title="{{ __('dashboard.view') }}"
                                        data-i18n-title="view"
                                        class="inline-grid size-8 place-items-center rounded-lg border border-slate-200 bg-white text-slate-600 transition hover:border-teal-300 hover:bg-teal-50 hover:text-teal-700 focus:outline-none focus-visible:ring-2 focus-visible:ring-teal-600 dark:border-slate-700 dark:bg-slate-900 dark:text-slate-300 dark:hover:border-teal-800 dark:hover:bg-teal-950/40 dark:hover:text-teal-300"
                                    >
                                        <svg class="size-3.5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true">
                                            <path stroke-linecap="round" stroke-linejoin="round" d="M2.5 12s3.3-6 9.5-6 9.5 6 9.5 6-3.3 6-9.5 6-9.5-6-9.5-6Z"></path>
                                            <circle cx="12" cy="12" r="2.5"></circle>
                                        </svg>
                                    </a>

                                    {{-- Edit Member --}}
                                    <a
                                        href="{{ route('members.edit', ['id' => $member->id]) }}"
                                        aria-label="Edit {{ $member->name }}"
                                        title="Edit {{ $member->name }}"
                                        class="inline-grid size-8 place-items-center rounded-lg border border-teal-200 bg-teal-50 text-teal-700 transition hover:bg-teal-100 dark:border-teal-900/70 dark:bg-teal-950/50 dark:text-teal-300"
                                    >
                                        <svg class="size-3.5" viewBox="0 0 24 24" fill="none"
                                            stroke="currentColor" stroke-width="2" aria-hidden="true">
                                            <path stroke-linecap="round" stroke-linejoin="round"
                                                d="M13.5 6.5l4 4M4 20l4.5-1 10-10a2.828 2.828 0 0 0-4-4l-10 10L4 20Z">
                                            </path>
                                        </svg>
                                    </a>

                                    {{-- Activate / Deactivate --}}
                                    <form
                                        action="{{ route('members.toggle-status', ['id' => $member->id]) }}"
                                        method="POST"
                                        data-confirmation-form
                                        data-confirmation-message-key="{{ $isActive ? 'confirm_deactivate_member' : 'confirm_activate_member' }}"
                                        data-member-name="{{ $member->name }}"
                                    >
                                        @csrf
                                        @method('PATCH')

                                        <button
                                            type="submit"
                                            class="inline-flex min-h-9 items-center gap-2 rounded-xl border border-teal-200 bg-white px-3 text-xs font-semibold text-teal-800 shadow-sm transition hover:border-teal-300 hover:bg-teal-50 hover:text-teal-900 hover:shadow focus:outline-none focus-visible:ring-2 focus-visible:ring-teal-600 focus-visible:ring-offset-2 active:scale-[0.98] dark:border-teal-800/80 dark:bg-slate-900 dark:text-teal-300 dark:hover:border-teal-700 dark:hover:bg-teal-950/60 dark:hover:text-teal-200 dark:focus-visible:ring-offset-slate-900"
                                        >
                                            <svg class="size-3.5 text-teal-600 dark:text-teal-400" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" aria-hidden="true">
                                                <path stroke-linecap="round" stroke-linejoin="round" d="M12 3v9m6.36-6.36a9 9 0 1 1-12.72 0"></path>
                                            </svg>
                                            <span data-i18n="{{ $isActive ? 'deactivate_member' : 'activate_member' }}">{{ $isActive ? __('dashboard.deactivate_member') : __('dashboard.activate_member') }}</span>
                                        </button>
                                    </form>

                                </div>
                            </td>

                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="px-5 py-14 text-center">
                                <span class="mx-auto mb-3 grid size-11 place-items-center rounded-full bg-slate-100 text-xl text-slate-400 dark:bg-slate-800">♙</span>
                                <p class="font-medium text-slate-700 dark:text-slate-200" data-i18n="no_members">{{ __('dashboard.no_members') }}</p>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        {{ $members->links('members.pagination') }}
        <div class="absolute inset-0 z-20 hidden place-items-center bg-white/70 backdrop-blur-[1px] dark:bg-slate-950/65" data-member-table-loading role="status" aria-label="Loading members">
            <svg class="size-8 animate-spin text-teal-600 dark:text-teal-400" viewBox="0 0 24 24" fill="none" aria-hidden="true">
                <circle class="opacity-25" cx="12" cy="12" r="9" stroke="currentColor" stroke-width="3"></circle>
                <path class="opacity-90" fill="currentColor" d="M12 3a9 9 0 0 1 9 9h-3a6 6 0 0 0-6-6V3Z"></path>
            </svg>
        </div>
    </section>
    </div>

    <x-confirmation-dialog
        title-key="confirm_status_change_title"
        :title="__('dashboard.confirm_status_change_title')"
        cancel-key="cancel"
        :cancel-label="__('dashboard.cancel')"
        confirm-key="confirm"
        :confirm-label="__('dashboard.confirm')"
    />
@endsection
