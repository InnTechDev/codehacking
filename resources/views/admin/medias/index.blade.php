@extends('layouts.admin')

@section('content')
    <h1>Galaries</h1>
    <div class='container mt-3'>
        <form action="{{ route('admin.delete.media') }}" method="post">
             @csrf
            <div class="form-group">
                <select name="" id="" class="select">
                    <option value="">Action</option>
                    <option value="">Delete</option>
                </select>
                
            </div><div class="form-group"><button class="btn btn-primary">Apply</button></div>
           
            <table class='table table-dark table-hover'>
                <thead>
                    <tr>
                        <th><input type="checkbox" id="check_all_box" name="" id=""></th>
                        <th>Id</th>
                        <th>Images</th>
                        <th>Created on</th>
                        <th>Delete</th>
                    </tr>
                </thead>
                <tbody>
                    @if (isset($images))
                        @foreach ($images as $image)
                            <tr>
                                <td><input type="checkbox" name="checkBoxArray[]" value="{{ $image->id }}" id=""></td>
                                <td>{{ $image->id }}</td>
                                <td><img width="100" src="{{ $image->file }}" alt=""></td>
                                <td>{{ $image->created_at->diffForHumans() }}</td>
                                <td>
                                    {{-- <form action="{{ route('medias.destroy', $image->id) }}" method="post"> --}}
                                       
                                        {{-- @method('DELETE') --}}
                                        <button name="deleteSingle" value="{{ $image->id }}" class="btn btn-danger">Delete</button>
                                    {{-- </form> --}}
                                </td>
                            </tr>
                        @endforeach
                    @endif
                    
                </tbody>
            </table>
        </form>
    </div>
    

@endsection
@section('script')
{{-- <script>
    $(document).ready(function() {
        $('#check_all_box').click(function() {
            alert('Helloo friends');
    })
</script> --}}
@endsection

'ssh.gb.stackcp.com' and the username 'inncodingtech.com'.

