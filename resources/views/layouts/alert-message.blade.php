@if(session('success'))
    <meta name="toast-success" content="{{ session('success') }}">
@endif

@if(session('error'))
    <meta name="toast-error" content="{{ session('error') }}">
@endif

@if(session('warning'))
    <meta name="toast-warning" content="{{ session('warning') }}">
@endif

@if(session('info'))
    <meta name="toast-info" content="{{ session('info') }}">
@endif