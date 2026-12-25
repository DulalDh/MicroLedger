@extends('layouts.dashboard')

@section('title', __('dashboard.dashboard'))
@section('title-key', 'dashboard')

@section('content')
    <x-dashboard.page-heading
        :title="__('dashboard.dashboard_title')"
        :description="__('dashboard.dashboard_description')"
        title-key="dashboard_title"
        description-key="dashboard_description"
    />

    <section class="rounded-2xl border border-dashed border-slate-300 bg-white px-6 py-12 text-center dark:border-slate-700 dark:bg-slate-900">
        <span aria-hidden="true" class="mx-auto grid size-12 place-items-center rounded-2xl bg-teal-50 text-2xl text-teal-700 dark:bg-teal-950 dark:text-teal-300">⌂</span>
        <p class="mt-4 text-sm text-slate-500 dark:text-slate-400" data-i18n="coming_soon">{{ __('dashboard.coming_soon') }}</p>
        <a href="{{ route('members.index') }}" class="mt-5 inline-flex rounded-lg bg-teal-700 px-4 py-2.5 text-sm font-semibold text-white hover:bg-teal-800" data-i18n="member_management">{{ __('dashboard.member_management') }}</a>
    </section>
@endsection
