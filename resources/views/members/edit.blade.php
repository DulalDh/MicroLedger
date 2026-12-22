 @extends("layouts.app")
    @section('title', 'Member Edit')

    @section('content')
    <h1>Member Edit</h1>    
    <form action="{{ route('members.update', ['id' => $member['id']]) }}" method="POST">
        @csrf
        @method('PUT')
        <div>
            <label for="name">Name:</label>
            <input type="text" name="name" id="name" value="{{ $member['name'] }}" required>
        </div>
        <div>
            <label for="phone">Phone:</label>
            <input type="text" name="phone" id="phone" value="{{ $member['phone'] }}" required>
        </div>
        <button type="submit">Update Member</button>
    </form>
    @endsection


