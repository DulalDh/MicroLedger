@extends('layouts.app')

@section('title', __('dashboard.loan_list'))
@section('title-key', 'loan_list')

@section('content')
    <x-dashboard.page-heading
        :title="__('dashboard.loan_list')"
        :description="__('dashboard.member_name_label').' '.$member->name"
        title-key="loan_list"
    />

    <section class="overflow-hidden rounded-2xl border border-slate-200 bg-white shadow-sm dark:border-slate-800 dark:bg-slate-900">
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
                    @forelse ($loans as $loan)
                        <tr>
                            <td class="px-5 py-4">{{ $loan->id }}</td>
                            <td class="px-5 py-4">{{ $loan->amount }}</td>
                            <td class="px-5 py-4">{{ $loan->created_at }}</td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="3" class="px-5 py-10 text-center text-slate-500 dark:text-slate-400" data-i18n="no_loans">{{ __('dashboard.no_loans') }}</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </section>
@endsection
