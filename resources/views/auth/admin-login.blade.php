@extends('layouts.public')

@section('title', 'Login admin')

@section('content')
    <div class="grid gap-[50px] lg:grid-cols-[540px_minmax(0,520px)] lg:justify-center">
        @include('auth._hero')

        <div class="rounded-2xl border border-line bg-white p-10 shadow-panel">
            <h1 class="text-[26px] font-semibold leading-[39px] text-ink">Masuk sebagai admin</h1>
            <p class="mt-2 text-sm leading-[21px] text-muted">Kelola katalog dan penjualan UMKM.</p>

            <form method="POST" action="{{ route('admin.login.store') }}" class="mt-8 space-y-5">
                @csrf

                @error('login')
                    <x-alert type="danger" title="Login gagal">{{ $message }} Periksa kembali lalu coba lagi.</x-alert>
                @enderror

                <x-input label="Email" name="email" type="email" placeholder="Masukkan email" :value="old('email')" autofocus />
                <x-input label="Kata sandi" name="password" type="password" placeholder="••••••••" />

                <x-button class="mt-1">Masuk</x-button>
            </form>

            <div class="mt-6 text-sm">
                <a href="{{ route('login') }}" class="block font-semibold text-muted hover:text-primary">Kembali ke login pelanggan</a>
            </div>

            <p class="mt-8 text-[13px] leading-5 text-muted">Isi kedua kolom sebelum melanjutkan.</p>
        </div>
    </div>
@endsection
