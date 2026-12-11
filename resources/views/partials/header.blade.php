{{-- UI / Header website --}}
<header class="bg-dark text-white">
    <div class="flex h-20 items-center justify-between px-7">
        <a href="{{ url('/') }}" class="text-xl font-semibold leading-[30px]">KATALOG UMKM</a>

        <nav class="flex items-center gap-2 text-sm leading-[21px]">
            @auth
                <span>{{ auth()->user()->isAdmin() ? 'Admin UMKM' : 'Pelanggan' }}</span>
                <span aria-hidden="true">/</span>
                <form method="POST" action="{{ route('logout') }}">
                    @csrf
                    <button type="submit" class="hover:underline">Keluar</button>
                </form>
            @else
                <a href="{{ route('login') }}" class="hover:underline">Login pelanggan</a>
                <span aria-hidden="true">/</span>
                <a href="{{ route('admin.login') }}" class="hover:underline">Login admin</a>
            @endauth
        </nav>
    </div>
</header>
