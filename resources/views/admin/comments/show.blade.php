@extends('layouts.admin')

@section('content')
    
    @if (count($comments) > 0)
       <h1>Comments </h1> 
     <table class='table table-dark table-hover'>
        <thead>
            <tr>
                <th>id</th>
                <th>Author</th>
                <th>email</th>
                <th>comment</th>
                <th>Created at</th>
                <th>View</th>
                <th>Replies</th>
            </tr>
        </thead>
        <tbody>
            @foreach ($comments as $comment)
            <tr>
                <td>{{ $comment->id }}</td>
                <td>{{ $comment->author }}</td>
                <td>{{ $comment->email }}</td>
                <td>{{ $comment->body }}</td>
                <td>{{ $comment->created_at->diffForHumans() }}</td>
                <td><a href="{{ route('post', $comment->post_id) }}">View Post</a></td>
                <td>
                    <form action="{{ route('comments.update', $comment->id) }}" method="post">
                        @csrf
                        @method('PATCH')
                        <button class="btn btn-{{  $comment->is_active?'success':'primary' }}">
                            {{  $comment->is_active?'Unapprove':'Approve' }}
                        </button>
                    </form>
                </td>
                <td>
                    <form action="{{ route('comments.destroy', $comment->id) }}" method="post">
                        @csrf
                        @method('DELETE')
                        <button class="btn btn-danger">Delete</button>
                    </form>
                </td>
                <td><a class="btn btn-primary" href="{{ route('reply.show', $comment->id) }}">View Replies</a></td>
            </tr>
            @endforeach
        </tbody>
    </table>
    @else
    <p class="text-center h3">No Comments</p>
    @endif
    
@endsection