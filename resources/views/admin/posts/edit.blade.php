@extends('layouts.admin')

@section('content')

    <h1>Edit Post</h1>
    <div class="row">
    <div class="col-sm-3"><img src="{{ $post->photo->file }}" alt=""></div>
        <div class="col-sm-9">
            <form action="{{ route('posts.update', $post->id) }}" method="post" enctype="multipart/form-data">
            @csrf
            @method('PUT')
            <div class="form-group">
                <label for="title"> Title: </label>
                <input type="text" name="title" id="" 
                placeholder="Enter Title" 
                class="form-control" value="{{$post->title }}">
                @error('title')
                <span class="invalid-feedback alert-danger"><strong>{{ $message }}</strong></span> 
                @enderror
            </div>

            <div class="form-group">
                <label for="category"> Category: </label>
                <select type="text" name="category_id" class="form-control">
                    @if ($categories)
                        @foreach ($categories as $category)
                            @if ($category->id == $post->category_id)
                               <option value="{{ $category->id }}">{{ $category->name }}</option>
                            @else
                            <option value="{{ $category->id }}">{{ $category->name }}</option>
                            @endif
                        @endforeach
                    @endif
                    
                </select>
                @error('category_id')
                <span class="invalid-feedback alert-danger"><strong>{{ $message }}</strong></span> 
                @enderror
            </div>

            <div class="form-group">
                <label for="photo"> Photo: </label>
                <input type="file" name="photo_id" id="" placeholder="Enter photo" class="file form-control">
                @error('photo_id')
                <span class="invalid-feedback alert-danger"><strong>{{ $message }}</strong></span> 
                @enderror
            </div>
            
            <div class="form-group">
                <label for="body"> Content: </label>
                <textarea type="text" name="body" id="" placeholder="Enter content" rows="7" class="form-control">{{ $post->body }}</textarea>
                @error('body')
                <span class="invalid-feedback alert-danger"><strong>{{ $message }}</strong></span> 
                @enderror
            </div>
            <button type="submit" class="btn btn-primary">Update changes</button>
        </form>
    </div>
</div>

@endsection