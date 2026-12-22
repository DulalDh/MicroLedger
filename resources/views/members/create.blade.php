 @extends("layouts.app")
    @section('title', 'Member Create')

    @section('content')
    <h1>Member Create</h1>    
    <form action="{{ route('members.store') }}" method="POST">
        @csrf
        <div>
            <label for="name">Name:</label>
            <input type="text" name="name" id="name" required>
        </div>
        <div>
            <label for="phone">Phone:</label>
            <input type="text" name="phone" id="phone" required>
        </div>
        <div>
            <label for="address">Address:</label>
            <input type="text" name="address" id="address" required>
        </div>
        <button type="submit">Create Member</button>
    </form>
    @endsection


