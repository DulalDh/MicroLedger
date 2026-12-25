@extends('layouts.dashboard')

@section('title', __('dashboard.member_management'))
@section('title-key', 'members_title')

@section('content')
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
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" class="px-5 py-14 text-center">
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
