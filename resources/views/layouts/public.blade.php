<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('title', 'Katalog') · {{ config('app.name') }}</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="min-h-screen">
    @include('partials.header')

    <main class="mx-auto max-w-[1200px] px-6 py-6">
        @include('partials.flash')
        @yield('content')
    </main>

    @stack('scripts')
</body>
</html>
