{{-- UI / Sidebar admin --}}
@php
    $menu = [
        ['Dashboard', 'admin.dashboard', 'admin.dashboard'],
        ['Produk', 'admin.products.index', 'admin.products.*'],
        ['Kategori', 'admin.categories.index', 'admin.categories.*'],
        ['Stok', 'admin.stocks.index', 'admin.stocks.*'],
        ['Transaksi', 'admin.transactions.index', 'admin.transactions.*'],
    ];
@endphp

<aside class="w-full shrink-0 rounded-xl border border-line bg-white px-3.5 py-5 lg:w-[180px] lg:self-stretch">
    <p class="mb-4 text-[13px] font-semibold uppercase leading-5 text-ink">Menu admin</p>

    <nav class="flex flex-col gap-4">
        @foreach ($menu as [$label, $route, $pattern])
            <a href="{{ route($route) }}"
               class="rounded-lg border border-line px-[18px] py-2.5 text-sm font-semibold leading-[21px] text-primary transition hover:bg-tint {{ request()->routeIs($pattern) ? 'bg-tint' : 'bg-white' }}">
                {{ $label }}
            </a>
        @endforeach
    </nav>
</aside>
