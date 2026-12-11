@extends('layouts.public')

@section('title', 'Login pelanggan')

@section('content')
    <div class="grid gap-[50px] lg:grid-cols-[540px_minmax(0,520px)] lg:justify-center">
        @include('auth._hero')

        <div class="rounded-2xl border border-line bg-white p-10 shadow-panel">
            <h1 class="text-[26px] font-semibold leading-[39px] text-ink">Masuk sebagai pelanggan</h1>
            <p class="mt-2 text-sm leading-[21px] text-muted">Masuk untuk melihat katalog produk UMKM.</p>

            <form method="POST" action="{{ route('login.store') }}" class="mt-8 space-y-5">
                @csrf

                @error('login')
                    <x-alert type="danger" title="Login gagal">{{ $message }} Periksa kembali lalu coba lagi.</x-alert>
                @enderror

                <x-input label="Email" name="email" type="email" placeholder="Masukkan email" :value="old('email')" autofocus />
                <x-input label="Kata sandi" name="password" type="password" placeholder="••••••••" />

                <x-button class="mt-1">Masuk</x-button>
            </form>

            <div class="mt-6 space-y-2 text-sm">
                <a href="{{ route('admin.login') }}" class="block font-semibold text-muted hover:text-primary">Masuk sebagai admin UMKM</a>
                <a href="{{ route('register') }}" class="block text-muted hover:text-primary">Belum punya akun? <span class="font-semibold">Daftar</span></a>
            </div>

            <p class="mt-8 text-[13px] leading-5 text-muted">Isi kedua kolom sebelum melanjutkan.</p>
        </div>
    </div>
@endsection
