@extends('layouts.admin')

@section('content')
    
    @if (count($replies) > 0)
    <h1>Comments Replies </h1> 
     <table class='table table-dark table-hover'>
        <thead>
            <tr>
                <th>id</th>
                <th>Author</th>
                <th>email</th>
                <th>comment</th>
                <th>Created at</th>
                <th>View</th>
            </tr>
        </thead>
        <tbody>
            @foreach ($replies as $reply)
            <tr>
                <td>{{ $reply->id }}</td>
                <td>{{ $reply->author }}</td>
                <td>{{ $reply->email }}</td>
                <td>{{ $reply->body }}</td>
                <td>{{ $reply->created_at->diffForHumans() }}</td>
                <td><a href="{{ route('post', $reply->comment_id) }}">View Post</a></td>
                <td>
                    <form action="{{ route('reply.update', $reply->id) }}" method="post">
                        @csrf
                        @method('PATCH')
                        <button class="btn btn-{{  $reply->is_active?'success':'primary' }}">
                            {{  $reply->is_active?'Un-approve':'Approve' }}
                        </button>
                    </form>
                </td>
                <td>
                    <form action="{{ route('reply.destroy', $reply->id) }}" method="post">
                        @csrf
                        @method('DELETE')
                        <button class="btn btn-danger">Delete</button>
                    </form>
                </td>
            </tr>
            @endforeach
        </tbody>
    </table>
    @else
    <p class="text-center h3">No Comments Replies</p>
    @endif
    
@endsection