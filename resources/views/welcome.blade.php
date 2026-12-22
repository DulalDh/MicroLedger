@extends('layouts.app')

@section('title', 'MicroLedger')

@section('content')
    <h1>Welcome to MicroLedger</h1>
    <p>Manage your members and their loans in one place.</p>
    <a href="{{ route('members.index') }}">View members</a>
@endsection
