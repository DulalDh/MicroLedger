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

    <x-member-form
        :action="route('members.update', ['id' => $member->id, 'return_to' => request('return_to')])"
        method="PUT"
        :member="$member"
        :submit-label="__('dashboard.update_member_button')"
        submit-key="update_member_button"
    />
@endsection
