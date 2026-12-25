@extends('layouts.app')

@section('title', __('dashboard.edit_member_title'))
@section('title-key', 'edit_member_title')

@section('content')
    <x-dashboard.page-heading
        :title="__('dashboard.edit_member_title')"
        :description="__('dashboard.members_description')"
        title-key="edit_member_title"
        description-key="members_description"
    />

    <form action="{{ route('members.update', ['id' => $member['id']]) }}" method="POST" class="mx-auto w-full max-w-2xl space-y-5 rounded-2xl border border-slate-200 bg-white p-5 shadow-sm dark:border-slate-800 dark:bg-slate-900 sm:p-7">
        @csrf
        @method('PUT')
        <div class="grid gap-2">
            <label for="name" class="text-sm font-semibold text-slate-700 dark:text-slate-200"><span data-i18n="name">{{ __('dashboard.name') }}</span> <span class="text-red-500" aria-hidden="true">*</span></label>
            <input type="text" name="name" id="name" value="{{ $member['name'] }}" required class="rounded-lg border border-slate-200 bg-white px-3 py-2.5 text-sm text-slate-900 outline-none focus:border-teal-600 focus:ring-2 focus:ring-teal-600/15 dark:border-slate-700 dark:bg-slate-950 dark:text-white">
        </div>
        <div class="grid gap-2">
            <label for="phone" class="text-sm font-semibold text-slate-700 dark:text-slate-200"><span data-i18n="phone">{{ __('dashboard.phone') }}</span> <span class="text-red-500" aria-hidden="true">*</span></label>
            <input type="text" name="phone" id="phone" value="{{ $member['phone'] }}" required class="rounded-lg border border-slate-200 bg-white px-3 py-2.5 text-sm text-slate-900 outline-none focus:border-teal-600 focus:ring-2 focus:ring-teal-600/15 dark:border-slate-700 dark:bg-slate-950 dark:text-white">
        </div>
        <button type="submit" class="rounded-lg bg-teal-700 px-4 py-2.5 text-sm font-semibold text-white hover:bg-teal-800" data-i18n="update_member_button">{{ __('dashboard.update_member_button') }}</button>
    </form>
@endsection
