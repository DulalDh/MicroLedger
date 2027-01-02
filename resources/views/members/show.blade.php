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

@endsection
