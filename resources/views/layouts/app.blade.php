<!DOCTYPE html>
<html lang="en">
<head>
 <meta charset="UTF-8">
 <meta name="viewport" content="width=device-width, initial-scale=1">
 <title>@yield('title', 'Carinderia') | TEAMpura</title>
</head>
<body>
 <x-header />
 <x-nav />
 <main>
 @if (session('success'))
 <p class="flash">{{ session('success') }}</p>
 @endif
 @yield('content')
 </main>
 <x-footer />
</body>
</html>