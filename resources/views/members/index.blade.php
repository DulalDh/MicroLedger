@extends('layouts.dashboard')

@section('title', __('dashboard.member_management'))
@section('title-key', 'members_title')

@section('content')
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
    <div class="flex items-end ">
        <a href="{{ route('members.create') }}" class="inline-flex items-center gap-2 rounded-lg bg-teal-700 px-4 py-2.5 text-sm font-semibold text-white transition hover:bg-teal-800 focus:outline-none focus:ring-2 focus:ring-teal-600 focus:ring-offset-2 dark:focus:ring-offset-slate-950">
            <svg class="size-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true">
                <path stroke-linecap="round" d="M12 5v14M5 12h14"></path>
            </svg>
            <span data-i18n="add_member">{{ __('dashboard.add_member') }}</span>
        </a>
    </div>
    <br/>
    <section class="overflow-hidden rounded-2xl border border-slate-200 bg-white shadow-sm dark:border-slate-800 dark:bg-slate-900">
        <div class="overflow-x-auto">
            <table class="w-full min-w-[760px] border-collapse text-left text-sm">
                <thead class="bg-slate-50 text-xs uppercase tracking-wide text-slate-500 dark:bg-slate-950/60 dark:text-slate-400">
                    <tr>
                        <th scope="col" class="px-5 py-3.5 font-semibold" data-i18n="name">{{ __('dashboard.name') }}</th>
                        <th scope="col" class="px-5 py-3.5 font-semibold" data-i18n="phone">{{ __('dashboard.phone') }}</th>
                        <th scope="col" class="px-5 py-3.5 font-semibold" data-i18n="address">{{ __('dashboard.address') }}</th>
                        <th scope="col" class="px-5 py-3.5 font-semibold" data-i18n="status">{{ __('dashboard.status') }}</th>
                        <th scope="col" class="px-5 py-3.5 font-semibold" data-i18n="joined">{{ __('dashboard.joined') }}</th>
                        <th scope="col" class="px-5 py-3.5 text-center font-semibold" data-i18n="actions">{{ __('dashboard.actions') }}</th>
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
                            <td class="px-5 py-4 text-center">
                                <a href="{{ route('members.edit', ['id' => $member->id]) }}" aria-label="Edit {{ $member->name }}" title="Edit {{ $member->name }}" class="inline-grid size-9 place-items-center rounded-lg border border-teal-200 bg-teal-50 text-teal-700 transition hover:border-teal-300 hover:bg-teal-100 hover:text-teal-800 focus:outline-none focus:ring-2 focus:ring-teal-600 focus:ring-offset-2 dark:border-teal-900/70 dark:bg-teal-950/50 dark:text-teal-300 dark:hover:border-teal-800 dark:hover:bg-teal-900/70 dark:hover:text-teal-200 dark:focus:ring-offset-slate-900">
                                    <svg class="size-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true">
                                        <path stroke-linecap="round" stroke-linejoin="round" d="M13.5 6.5l4 4M4 20l4.5-1 10-10a2.828 2.828 0 0 0-4-4l-10 10L4 20Z"></path>
                                    </svg>
                                </a>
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
    </section>
@endsection
