@extends('layouts.admin')

@section('content')

    <div class="row">
        <div class="col-sm-5"><h1>Category</h1>
            <form action="{{ route('categories.store') }}" method="post">
                @csrf
                <div class="form-group">
                    <label for="name">Name: </label>
                    <input type="text" 
                        name="name" id="" 
                        placeholder="Enter category" 
                        class="form-control">
                        @error('name')
                            <span class="alert-danger"><strong>{{ $message }}</strong></span>
                        @enderror
                </div>
                <button type="submit" class="btn btn-primary">Create</button>
            </form>
        </div>
        <div class="col-sm-7">
            {{-- <div class='container mt-3'> --}}
                <h2>Categories</h2>
                <table class='table table-dark table-hover'>
                    <thead>
                        <tr>
                            <th>id</th>
                            <th>Name</th>
                            <th>Created on</th>
                        </tr>
                    </thead>
                    <tbody>
                        @if ($categories)
                            @foreach ($categories as $category)
                                <tr>
                                    <td>{{ $category->id }}</td>
                                    <td><a href="{{ route('categories.edit', $category->id) }}">{{ $category->name }}</a></td>
                                    <td>{{ $category->created_at->diffForHumans() }}</td>
                                </tr>
                            @endforeach
                        @endif
                    </tbody>
                </table>
            {{-- </div> --}}
            
        </div>
    </div>

@endsection