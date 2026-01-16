@extends('layouts.admin')

@section('content')

    <div class="row">
        <div class="col-sm-5">
            <h1>Category</h1>
            <form action="{{ route('categories.update', $category->id) }}" method="post">
                @csrf
                @method('PUT')
                <div class="form-group">
                    <label for="name">Name: </label>
                    <input type="text"
                        name="name" id="" 
                        placeholder="Enter category" 
                        class="form-control" 
                        value="{{ $category->name }}">
                        @error('name')
                            <span class="alert-danger"><strong>{{ $message }}</strong></span>
                        @enderror
                </div>
                <button type="submit" class="btn btn-primary form-control">Update</button>
            </form>
            <div class="d-flex">
            <form action="{{ route('categories.destroy', $category->id) }}" method="post">
                @csrf
                @method('DELETE')
                <button class="btn btn-danger form-control">Delete</button>
            </form>
            </div>
        </div>
        
    </div>
@endsection