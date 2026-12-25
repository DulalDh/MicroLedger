@extends('layouts.app')

@section('title', 'Members List')

@section('content')
    <h1>Member Management</h1>

    <form action="{{ route('members.index') }}" method="GET">
        <label for="search">Search member:</label>
        <input
            id="search"
            name="search"
            type="search"
            value="{{ $search }}"
            placeholder="Search by name..."
        >
        <button type="submit">Search</button>
        @if ($search !== '')
            <a href="{{ route('members.index') }}">Clear</a>
        @endif
    </form>

    <table>
        <thead>
            <tr>
                <th>Name</th>
                <th>Status</th>
            </tr>
        </thead>
        <tbody>
            @forelse ($members as $member)
                <tr>
                    <td>{{ $member->name }}</td>
                    <td>{{ $member->status }}</td>
                </tr>
            @empty
                <tr>
                    <td colspan="2">No members found.</td>
                </tr>
            @endforelse
        </tbody>
    </table>
@endsection
