@extends('layouts.dashboard')

@section('title', __('dashboard.member_management'))
@section('title-key', 'members_title')

@section('content')
    <x-dashboard.page-heading
        :title="__('dashboard.members_title')"
        :description="__('dashboard.members_description')"
        title-key="members_title"
        description-key="members_description"
    />

    <div class="mb-6 grid gap-4 sm:grid-cols-2">
        <x-dashboard.stat-card
            :label="__('dashboard.total_members')"
            :value="number_format($memberCount)"
            :detail="__('dashboard.member_count_detail')"
            symbol="♙"
            label-key="total_members"
            detail-key="member_count_detail"
        />
        <x-dashboard.stat-card
            :label="__('dashboard.active_members')"
            :value="number_format($activeMemberCount)"
            :detail="__('dashboard.active_member_count_detail')"
            symbol="✓"
            label-key="active_members"
            detail-key="active_member_count_detail"
        />
    </div>

    <section class="overflow-hidden rounded-2xl border border-slate-200 bg-white shadow-sm dark:border-slate-800 dark:bg-slate-900">
        <div class="flex flex-col gap-4 border-b border-slate-200 px-4 py-4 dark:border-slate-800 sm:flex-row sm:items-center sm:justify-between sm:px-5">
            <div>
                <h2 class="font-semibold text-slate-950 dark:text-white" data-i18n="member_directory">{{ __('dashboard.member_directory') }}</h2>
                <p class="mt-1 text-xs text-slate-500 dark:text-slate-400" data-i18n="member_directory_detail">{{ __('dashboard.member_directory_detail') }}</p>
            </div>

            <form action="{{ route('members.index') }}" method="GET" class="flex w-full gap-2 sm:w-auto">
                <label for="member-search" class="sr-only" data-i18n="search">{{ __('dashboard.search') }}</label>
                <input
                    id="member-search"
                    type="search"
                    name="search"
                    value="{{ $search }}"
                    placeholder="{{ __('dashboard.search_placeholder') }}"
                    data-i18n-placeholder="search_placeholder"
                    class="min-w-0 flex-1 rounded-lg border border-slate-200 bg-white px-3 py-2 text-sm text-slate-900 outline-none placeholder:text-slate-400 focus:border-teal-600 focus:ring-2 focus:ring-teal-600/15 dark:border-slate-700 dark:bg-slate-950 dark:text-white sm:w-64"
                >
                <input type="hidden" name="sort" value="{{ $sort }}">
                <input type="hidden" name="direction" value="{{ $direction }}">
                <button type="submit" class="rounded-lg bg-teal-700 px-4 py-2 text-sm font-semibold text-white hover:bg-teal-800 focus:outline-none focus:ring-2 focus:ring-teal-600 focus:ring-offset-2 dark:focus:ring-offset-slate-900">
                    <span data-i18n="search">{{ __('dashboard.search') }}</span>
                </button>
                @if ($search !== '')
                    <a href="{{ route('members.index') }}" class="rounded-lg border border-slate-200 px-3 py-2 text-sm font-medium text-slate-600 hover:bg-slate-50 dark:border-slate-700 dark:text-slate-300 dark:hover:bg-slate-800" data-i18n="clear">{{ __('dashboard.clear') }}</a>
                @endif
            </form>
        </div>

        <div class="overflow-x-auto">
            <table class="w-full min-w-[760px] border-collapse text-left text-sm">
                <thead class="bg-slate-50 text-xs uppercase tracking-wide text-slate-500 dark:bg-slate-950/60 dark:text-slate-400">
                    <tr>
                        <th scope="col" class="px-5 py-3.5 font-semibold"><x-dashboard.sort-link column="name" :label="__('dashboard.name')" label-key="name" :sort="$sort" :direction="$direction" /></th>
                        <th scope="col" class="px-5 py-3.5 font-semibold"><x-dashboard.sort-link column="phone" :label="__('dashboard.phone')" label-key="phone" :sort="$sort" :direction="$direction" /></th>
                        <th scope="col" class="px-5 py-3.5 font-semibold"><span data-i18n="address">{{ __('dashboard.address') }}</span></th>
                        <th scope="col" class="px-5 py-3.5 font-semibold"><x-dashboard.sort-link column="status" :label="__('dashboard.status')" label-key="status" :sort="$sort" :direction="$direction" /></th>
                        <th scope="col" class="px-5 py-3.5 font-semibold"><x-dashboard.sort-link column="created_at" :label="__('dashboard.joined')" label-key="joined" :sort="$sort" :direction="$direction" /></th>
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
                                <span class="mx-auto mb-3 grid size-11 place-items-center rounded-full bg-slate-100 text-xl text-slate-400 dark:bg-slate-800">⌕</span>
                                <p class="font-medium text-slate-700 dark:text-slate-200" data-i18n="no_members">{{ __('dashboard.no_members') }}</p>
                                @if ($search !== '')
                                    <a href="{{ route('members.index') }}" class="mt-2 inline-block text-sm font-semibold text-teal-700 hover:underline dark:text-teal-300" data-i18n="clear">{{ __('dashboard.clear') }}</a>
                                @endif
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <x-dashboard.pagination :paginator="$members" />
    </section>
@endsection
