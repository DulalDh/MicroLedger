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

    <x-member-form
        :action="route('members.store')"
        method="POST"
        :submit-label="__('dashboard.create_member_button')"
        submit-key="create_member_button"
    />
@endsection
