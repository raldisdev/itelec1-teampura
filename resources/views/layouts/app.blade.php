<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('title', 'Carinderia') | TEAMpura</title>
    <link rel="stylesheet" href="{{ asset('css/style.css') }}">
</head>
<body>
    <x-header />
    <x-nav />
    <main class="container">
        @if (session('success'))
            <p class="flash">{{ session('success') }}</p>
        @endif
        @yield('content')
    </main>
    <x-footer />
</body>
</html>
