@extends('layouts.admin')

@section('content')

<h1>Create Users</h1>
<form action="{{ route('users.store') }}" method="post" enctype="multipart/form-data">
    @csrf
    <div class="form-group">
        <label for="name"> Name: </label>
        <input type="text" name="name" id="" 
        placeholder="Enter Name" class="form-control" value="{{ old('name') }}">
        @error('name')
           <span class="invalid-feedback alert-danger"><strong>{{ $message }}</strong></span> 
        @enderror
    </div>

    <div class="form-group">
        <label for="email"> Email: </label>
        <input type="text" name="email" id="" 
        placeholder="Enter Email" 
        class="form-control" value="{{ old('email') }}">
        @error('email')
           <span class="invalid-feedback alert-danger"><strong>{{ $message }}</strong></span> 
        @enderror
    </div>

    <div class="form-group">
        @if ($roles->isNotEmpty())
        <label for="">Role: </label>
        <select name="role_id" id="" class="form-control">
            <option value="">Select Role</option>
            @foreach ($roles as $role)
                <option value="{{ $role->id }}">{{ $role->name }}</option>
            @endforeach 
        </select>
        @endif
        @error('role_id')
           <span class="invalid-feedback alert-danger"><strong>{{ $message }}</strong></span> 
        @enderror
    </div>
    <div class="form-group">
        <label for="">Status: </label>
        <select name="is_active" id="" class="form-control">
            <option value="">Choose Status</option>
            <option value="0">Deactivate</option>
            <option value="1">Activate</option> 
        </select>
        @error('is_active')
           <span class="invalid-feedback alert-danger"><strong>{{ $message }}</strong></span> 
        @enderror
    </div>
    <div class="form-group">
        <label for="photo"> Photo: </label>
        <input type="file" name="photo_id" id="" placeholder="Enter photo" class="file form-control">
    </div>
    <div class="form-group">
        <label for="password"> Password: </label>
        <input type="password" name="password" id="" placeholder="Enter password" class="form-control">
        @error('password')
           <span class="invalid-feedback alert-danger"><strong>{{ $message }}</strong></span> 
        @enderror
    </div>
    <button type="submit" class="btn btn-primary">Submit</button>
</form>

@endsection