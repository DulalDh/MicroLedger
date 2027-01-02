@extends('layouts.dashboard')

@section('title', 'Member Details')

@section('content')

    <x-dashboard.page-heading
        title="Member Details"
        description="View complete member information."
    />

    {{-- Member Information --}}
    <div class="mt-6 rounded-xl border border-slate-200 bg-white p-6 shadow-sm dark:border-slate-800 dark:bg-slate-900">

        <div class="mb-6 flex items-center justify-between">
            <h2 class="text-lg font-semibold text-slate-900 dark:text-white">
                Personal Information
            </h2>

            <a
                href="{{ route('members.edit', ['id' => $member->id, 'return_to' => 'show']) }}"
                class="rounded-lg bg-teal-700 px-4 py-2 text-sm font-semibold text-white transition hover:bg-teal-800"
            >
                Edit Member
            </a>
        </div>

        <div class="grid grid-cols-1 gap-6 sm:grid-cols-2">

            {{-- Name --}}
            <div>
                <p class="text-sm text-slate-500 dark:text-slate-400">
                    Full Name
                </p>
                <p class="mt-1 font-medium text-slate-900 dark:text-white">
                    {{ $member->name }}
                </p>
            </div>

            {{-- Phone --}}
            <div>
                <p class="text-sm text-slate-500 dark:text-slate-400">
                    Phone Number
                </p>
                <p class="mt-1 font-medium text-slate-900 dark:text-white">
                    {{ $member->phone }}
                </p>
            </div>

            {{-- Email --}}
            <div>
                <p class="text-sm text-slate-500 dark:text-slate-400">
                    Email Address
                </p>
                <p class="mt-1 font-medium text-slate-900 dark:text-white">
                    {{ $member->email ?: 'N/A' }}
                </p>
            </div>

            {{-- Status --}}
            <div>
                <p class="text-sm text-slate-500 dark:text-slate-400">
                    Account Status
                </p>

                @if ($member->status === 'active')
                    <span class="mt-1 inline-flex rounded-full bg-emerald-100 px-3 py-1 text-xs font-semibold text-emerald-700 dark:bg-emerald-900/30 dark:text-emerald-400">
                        Active
                    </span>
                @else
                    <span class="mt-1 inline-flex rounded-full bg-slate-100 px-3 py-1 text-xs font-semibold text-slate-700 dark:bg-slate-800 dark:text-slate-300">
                        Inactive
                    </span>
                @endif
            </div>

            {{-- Address --}}
            <div class="sm:col-span-2">
                <p class="text-sm text-slate-500 dark:text-slate-400">
                    Address
                </p>
                <p class="mt-1 font-medium text-slate-900 dark:text-white">
                    {{ $member->address ?: 'N/A' }}
                </p>
            </div>

            {{-- Registration Date --}}
            <div>
                <p class="text-sm text-slate-500 dark:text-slate-400">
                    Registration Date
                </p>
                <p class="mt-1 font-medium text-slate-900 dark:text-white">
                    {{ $member->created_at?->format('d M Y') ?? 'N/A' }}
                </p>
            </div>

        </div>

        <div class="mt-8 border-t border-slate-200 pt-5 dark:border-slate-800">
            <a
                href="{{ route('members.index') }}"
                class="text-sm font-semibold text-teal-700 hover:text-teal-800 dark:text-teal-400"
            >
                ← Back to Members
            </a>
        </div>

    </div>

    <section class="mt-6 overflow-hidden rounded-xl border border-slate-200 bg-white shadow-sm dark:border-slate-800 dark:bg-slate-900">
        <div class="border-b border-slate-200 px-6 py-4 dark:border-slate-800">
            <h2 class="text-lg font-semibold text-slate-900 dark:text-white" data-i18n="loan_list">
                {{ __('dashboard.loan_list') }}
            </h2>
        </div>

        <div class="overflow-x-auto">
            <table class="w-full min-w-[520px] border-collapse text-left text-sm">
                <thead class="bg-slate-50 text-xs uppercase tracking-wide text-slate-500 dark:bg-slate-950/60 dark:text-slate-400">
                    <tr>
                        <th scope="col" class="px-5 py-3.5 font-semibold" data-i18n="loan_id">{{ __('dashboard.loan_id') }}</th>
                        <th scope="col" class="px-5 py-3.5 font-semibold" data-i18n="amount">{{ __('dashboard.amount') }}</th>
                        <th scope="col" class="px-5 py-3.5 font-semibold" data-i18n="created_at">{{ __('dashboard.created_at') }}</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100 dark:divide-slate-800">
                    @forelse ($member->loans as $loan)
                        <tr>
                            <td class="px-5 py-4">{{ $loan->id }}</td>
                            <td class="px-5 py-4">{{ $loan->amount }}</td>
                            <td class="px-5 py-4">{{ $loan->created_at?->translatedFormat('d M Y') ?? '—' }}</td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="3" class="px-5 py-10 text-center text-slate-500 dark:text-slate-400" data-i18n="no_loans">
                                {{ __('dashboard.no_loans') }}
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </section>

@endsection
