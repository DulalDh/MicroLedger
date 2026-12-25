@extends('layouts.app')

@section('title', __('dashboard.brand'))
@section('title-key', 'brand')

@section('content')
    <x-dashboard.page-heading
        :title="__('dashboard.welcome_title')"
        :description="__('dashboard.welcome_description')"
        title-key="welcome_title"
        description-key="welcome_description"
    >
        <a href="{{ route('members.index') }}" class="inline-flex rounded-lg bg-teal-700 px-4 py-2.5 text-sm font-semibold text-white hover:bg-teal-800" data-i18n="view_members">{{ __('dashboard.view_members') }}</a>
    </x-dashboard.page-heading>
@endsection
