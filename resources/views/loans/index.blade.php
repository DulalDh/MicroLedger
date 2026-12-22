@extends('layouts.app')

@section('title', 'Member Loan List')

@section('content')

    <h1>Member Loan List</h1>

    @if ($member)
      <h3>Member Name: {{ $member->name }}</h3>  
    @endif

    <table>
        <thead>
            <tr>
                <th>Loan ID</th>
                <th>Amount</th>
                <th>Created At</th>
            </tr>
        </thead>

        <tbody>
            @forelse ($loans as $loan)
                <tr>
                    <td>{{ $loan->id }}</td>
                    <td>{{ $loan->amount }}</td>
                    <td>{{ $loan->created_at }}</td>
                </tr>
            @empty
                <tr>
                    <td colspan="3">No Loan Found!</td>
                </tr>
            @endforelse
        </tbody>
    </table>

@endsection