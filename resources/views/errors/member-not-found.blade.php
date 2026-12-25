@extends('layouts.app')

@section('title', __('dashboard.member_not_found_title'))
@section('title-key', 'member_not_found_title')

@section('content')
    <section class="rounded-2xl border border-slate-200 bg-white px-6 py-12 text-center shadow-sm dark:border-slate-800 dark:bg-slate-900">
        <h1 class="text-2xl font-bold text-slate-950 dark:text-white" data-i18n="member_not_found_title">{{ __('dashboard.member_not_found_title') }}</h1>
        <p class="mt-3 text-sm text-slate-500 dark:text-slate-400" data-i18n="member_not_found_message">{{ __('dashboard.member_not_found_message') }}</p>
    </section>
@endsection
