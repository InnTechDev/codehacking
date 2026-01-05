<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Page Not Found</title>
    <meta name="viewport" content="width=device-width, initial-scale=1">

    {{-- Optional --}}
    <link href="{{ asset('css/app.css') }}" rel="stylesheet">
</head>
<body class="min-h-screen flex items-center justify-center bg-gray-100">
    <div class="text-center">
        <h1 class="text-6xl font-bold text-red-600">404</h1>
        <p class="mt-4 text-xl">Oops! The page you are looking for does not exist.</p>

        <a href="{{ url('/') }}"
           class="mt-6 inline-block px-6 py-3 bg-blue-600 text-white rounded">
            Go Home
        </a>
    </div>
</body>
</html>
