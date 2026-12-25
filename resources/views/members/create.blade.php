@extends('layouts.app')

@section('title', __('dashboard.create_member_title'))
@section('title-key', 'create_member_title')

@section('content')
    <x-dashboard.page-heading
        :title="__('dashboard.create_member_title')"
        :description="__('dashboard.members_description')"
        title-key="create_member_title"
        description-key="members_description"
    />

    <form action="{{ route('members.store') }}" method="POST" class="mx-auto w-full max-w-2xl space-y-5 rounded-2xl border border-slate-200 bg-white p-5 shadow-sm dark:border-slate-800 dark:bg-slate-900 sm:p-7">
        @csrf
        <div class="grid gap-2">
            <label for="name" class="text-sm font-semibold text-slate-700 dark:text-slate-200"><span data-i18n="name">{{ __('dashboard.name') }}</span> <span class="text-red-500" aria-hidden="true">*</span></label>
            <input type="text" name="name" id="name" required class="rounded-lg border border-slate-200 bg-white px-3 py-2.5 text-sm text-slate-900 outline-none focus:border-teal-600 focus:ring-2 focus:ring-teal-600/15 dark:border-slate-700 dark:bg-slate-950 dark:text-white">
        </div>
        <div class="grid gap-2">
            <label for="email" class="text-sm font-semibold text-slate-700 dark:text-slate-200" data-i18n="email">{{ trans()->has('dashboard.email') ? __('dashboard.email') : 'Email' }}</label>
            <input type="email" name="email" id="email" class="rounded-lg border border-slate-200 bg-white px-3 py-2.5 text-sm text-slate-900 outline-none focus:border-teal-600 focus:ring-2 focus:ring-teal-600/15 dark:border-slate-700 dark:bg-slate-950 dark:text-white">
        </div>
        <div class="grid gap-2">
            <label for="phone" class="text-sm font-semibold text-slate-700 dark:text-slate-200"><span data-i18n="phone">{{ __('dashboard.phone') }}</span> <span class="text-red-500" aria-hidden="true">*</span></label>
            <input type="text" name="phone" id="phone" required class="rounded-lg border border-slate-200 bg-white px-3 py-2.5 text-sm text-slate-900 outline-none focus:border-teal-600 focus:ring-2 focus:ring-teal-600/15 dark:border-slate-700 dark:bg-slate-950 dark:text-white">
        </div>
        <div class="grid gap-2">
            <label for="address" class="text-sm font-semibold text-slate-700 dark:text-slate-200"><span data-i18n="address">{{ __('dashboard.address') }}</span></label>
            <input type="text" name="address" id="address" class="rounded-lg border border-slate-200 bg-white px-3 py-2.5 text-sm text-slate-900 outline-none focus:border-teal-600 focus:ring-2 focus:ring-teal-600/15 dark:border-slate-700 dark:bg-slate-950 dark:text-white">
        </div>
        <div class="grid gap-2">
            <label for="status" class="text-sm font-semibold text-slate-700 dark:text-slate-200"><span data-i18n="status">{{ __('dashboard.status') }}</span> <span class="text-red-500" aria-hidden="true">*</span></label>
            <select name="status" id="status" required class="rounded-lg border border-slate-200 bg-white px-3 py-2.5 text-sm text-slate-900 outline-none focus:border-teal-600 focus:ring-2 focus:ring-teal-600/15 dark:border-slate-700 dark:bg-slate-950 dark:text-white">
                <option value="active" data-i18n="active">{{ __('dashboard.active') }}</option>
                <option value="inactive" data-i18n="inactive">{{ __('dashboard.inactive') }}</option>
            </select>
        </div>
        <button type="submit" class="rounded-lg bg-teal-700 px-4 py-2.5 text-sm font-semibold text-white hover:bg-teal-800" data-i18n="create_member_button">{{ __('dashboard.create_member_button') }}</button>
    </form>
@endsection
