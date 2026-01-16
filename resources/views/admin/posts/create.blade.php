@extends('layouts.admin')
@section('script')
<x-head.config/>
@endsection
@section('header')
<x-head.tinymce-config/>
@endsection
@section('content')

    <h1>Create Post</h1>

<form action="{{ route('admin.posts.store') }}" method="post" enctype="multipart/form-data">
    @csrf
    <div class="form-group">
        <label for="title"> Title: </label>
        <input type="text" name="title" id="" 
        placeholder="Enter Title" class="form-control">
        @error('title')
           <span class="invalid-feedback alert-danger"><strong>{{ $message }}</strong></span> 
        @enderror
    </div>

    <div class="form-group">
        <label for="category"> Category: </label>
        <select type="text" name="category_id" class="form-control">
            <option value="1">Select</option>
            @if ($categories)
                @foreach ($categories as $category)
                    <option value="{{ $category->id }}">{{ $category->name }}</option>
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
        
        <textarea type="text" 
        name="body"
        id="summernote-editor" 
        placeholder="Enter content" 
        rows="7" class="form-control my-editor"></textarea>
        @error('body')
           <span class="invalid-feedback alert-danger"><strong>{{ $message }}</strong></span>
        @enderror
    </div>
    <button type="submit" class="btn btn-primary">Submit</button>
</form>
<!-- Example of a form that Dropzone can take over -->


@endsection
