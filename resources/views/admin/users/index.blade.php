@extends('layouts.admin')

@section('content')
    
    <div class='table-responsive'>
    <h2>Users</h2>
    @if ($users->isNotEmpty())
     <table class='table table-dark table-hover '>
    <thead>
            <tr>
                <th>Id</th>
                <th>Image</th>
                <th>Lastname</th>
                <th>Email</th>
                <th>Role</th>
                <th>Status</th>
                <th>Created at</th>
                <th>Updated at</th>
            </tr>
    </thead>
    <tbody>
        @foreach ($users as $user)
            <tr>
                <td>{{ $user->id }}</td>
                <td><img width="50" src="{{ $user->photo?$user->photo->file:'no image' }}" alt="No image"></td>
                <td><a href="{{ route('users.edit', $user->id) }}">{{ $user->name}}</a></td>
                <td>{{ $user->email }}</td>
                <td>{{ $user->role? $user->role->name:'none' }}</td>
                <td>{{ $user->is_active == 1 ?'active': 'Not active' }}</td>
                <td>{{ $user->created_at->diffForHumans() }}</td>
                <td>{{ $user->updated_at->diffForHumans() }}</td>
            </tr>
        @endforeach  
    </tbody>
    </table>
     @endif
    </div>
    
@endsection

