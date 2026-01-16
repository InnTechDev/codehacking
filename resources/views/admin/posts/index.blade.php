@extends('layouts.admin')

@section('content')

    <h1>Posts</h1>
    @if (Session::has('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif
<div class='table-responsive'>
    @if ($posts->isNotEmpty())
     <table class='table table-dark table-hover '>
    <thead>
        <tr>
            <th>Id</th>
            <th>User</th>
            <th>Post Image</th>
            <th>Category</th>
            <th>Title</th>
            <th>Body</th>
            <th>view</th>
            <th>Created at</th>
            <th>Updated at</th>
        </tr>
    </thead>
    <tbody>
        @foreach ($posts as $post)
            <tr>
                <td>{{ $post->id }}</td>
                <td>{{ $post->user->name }} <img src="http://placehold.it/300x500" alt=""></td>
                <td><a href="{{ route('posts.edit', $post->id) }}">
                    <img width="50" src="{{ $post->photo?$post->photo->file:'' }}"</a></td>
                <td>
                    @if ($categories)
                        {{ $categories->contains($post->category_id)?$post->category->name:'Not Category' }}
                    @endif
                </td>
                <td>{{ $post->title}}</td>
                <td><a href="{{ route('comments.show', $post->id) }}">Comments</a></td>
                <td>{{ substr($post->body,0, 30) }}</td>
                <td><a href="{{ route('post', $post->slug) }}">view post</a></td>
                <td>{{ $post->created_at->diffForHumans() }}</td>
                <td>{{ $post->updated_at->diffForHumans() }}</td>
            </tr>
        @endforeach
    </tbody>
    </table>
     @endif
   
</div>

        {{ $posts->links() }}
    
 
@endsection