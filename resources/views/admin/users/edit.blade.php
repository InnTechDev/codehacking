@extends('layouts.admin')

@section('content')
    <h1>Edit Users</h1>
    <div class="col-sm-3">
        <img src="{{ $user->photo?$user->photo->file:'no image' }}" alt="" class="img-responsive circle-rounded">
    </div>
    <div class="col-sm-9">
<form action="{{ route('users.update', $user->id) }}" method="post" enctype="multipart/form-data">
    @csrf
    @method('PUT')
    <div class="form-group">
        <label for="name"> Name: </label>
        <input type="text" name="name" id="" value="{{ $user->name }}"
        placeholder="Enter Name" 
        class="form-control">
        @error('name')
           <span class="invalid-feedback alert-danger"><strong>{{ $message }}</strong></span> 
        @enderror
    </div>

    <div class="form-group">
        <label for="email"> Email: </label>
        <input type="text" name="email" value="{{ $user->email }}" id="" 
        placeholder="Enter Email" 
        class="form-control">
        @error('email')
           <span class="invalid-feedback alert-danger"><strong>{{ $message }}</strong></span> 
        @enderror
    </div>

    <div class="form-group">
        @if ($roles->isNotEmpty())
        <label for="">Role: </label>
        <select name="role_id" id="" class="form-control">
            <option value="{{ $user->role_id }}">{{ $user->role_id?$user->role->name:'Select Role' }}</option>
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
            <option value="{{ $user->is_active == 1 ? $user->is_active:'' }}">{{ $user->is_active == 1 ? 'Active':'Choose Status' }}</option>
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
    <div class="form-group d-flex align-items-center">
        <button type="submit" class="btn btn-primary align-items-center">Update</button>
        <a href="#" class="btn btn-danger delete-user">Delete user</a>
    </div>
</form>
<form action="{{ route('users.destroy', $user->id) }}" method="post" id="delete-user">
    @csrf
    @method('DELETE')
</form>

</div>
@endsection