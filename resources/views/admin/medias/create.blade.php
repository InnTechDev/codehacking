@extends('layouts.admin')
@section('styles')
    <link rel="stylesheet" href="https://unpkg.com/dropzone@5/dist/min/dropzone.min.css" type="text/css" />
@endsection

@section('content')
    <h1>Upload Media</h1>
    <div class="col-sm-12">
        <div class="my-dropzone"></div>
<form action="{{ route('medias.store') }}" class="dropzone" id="my-awesome-dropzone" method="post">
    @csrf
</form>
</div>
@endsection

@section('script')
    <script src="https://unpkg.com/dropzone@5/dist/min/dropzone.min.js"></script>
@endsection