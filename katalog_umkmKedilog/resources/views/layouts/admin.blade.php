<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('title', 'Admin') · {{ config('app.name') }}</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="min-h-screen bg-gray-50 text-gray-800">
    <div class="flex min-h-screen">
        <aside class="w-56 shrink-0 border-r border-gray-200 bg-white p-4">
            <p class="mb-6 text-lg font-semibold text-indigo-700">{{ config('app.name') }}</p>

            @php
                $menu = [
                    ['Dashboard', 'admin.dashboard', 'admin.dashboard'],
                    ['Produk', 'admin.products.index', 'admin.products.*'],
                    ['Kategori', 'admin.categories.index', 'admin.categories.*'],
                    ['Stok', 'admin.stocks.index', 'admin.stocks.*'],
                    ['Transaksi', 'admin.transactions.index', 'admin.transactions.*'],
                ];
            @endphp

            <nav class="space-y-1 text-sm">
                @foreach ($menu as [$label, $route, $pattern])
                    <a href="{{ route($route) }}"
                       class="block rounded-lg px-3 py-2 {{ request()->routeIs($pattern) ? 'bg-indigo-50 font-medium text-indigo-700' : 'text-gray-600 hover:bg-gray-100' }}">
                        {{ $label }}
                    </a>
                @endforeach
            </nav>

            <form method="POST" action="{{ route('logout') }}" class="mt-8">
                @csrf
                <button type="submit" class="text-sm text-gray-500 hover:text-red-600">Keluar</button>
            </form>
        </aside>

        <main class="flex-1 p-8">
            @if (session('success'))
                <x-alert type="success" class="mb-4">{{ session('success') }}</x-alert>
            @endif
            @if (session('error'))
                <x-alert type="danger" class="mb-4">{{ session('error') }}</x-alert>
            @endif

            @yield('content')
        </main>
    </div>
</body>
</html>
