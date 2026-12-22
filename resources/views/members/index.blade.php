 @extends("layouts.app")
    @section('title', 'Members List')

    @section('content')
    <h1>Members List</h1>    
    <a href="{{ route('members.store') }}">Add New Member</a>    
    <table>
        <thead>
            <tr>
                <th>Name</th>
                <th>Status</th>
                <th>Actions</th>
            </tr>
        </thead>
        <tbody>
            @forelse ( $members as $member) 
                <tr>
                    <td>{{ $member['name'] }}</td>
                    <td>
                        @if ($member['status'] === 'Active')
                            <span style="color: green;">Active Member</span>
                        @else
                            <span style="color: red;">Inactive Member</span>    
                        @endif
                    </td>
                    <td>
                        <a href="{{ route('members.edit', ['id' => $member['id']]) }}">Edit</a>
                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="3">No members found.</td>
                </tr>
            @endforelse

        </tbody>
    </table>

    <div id="vue-app">
         <h2>@{{ message }}</h2>
    </div>

    @endsection


