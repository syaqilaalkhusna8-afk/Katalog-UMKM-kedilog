@extends('layouts.public')

@section('title', 'Daftar pelanggan')

@section('content')
    <div class="grid gap-[50px] lg:grid-cols-[540px_minmax(0,520px)] lg:justify-center">
        @include('auth._hero')

        <div class="rounded-2xl border border-line bg-white p-10 shadow-panel">
            <h1 class="text-[26px] font-semibold leading-[39px] text-ink">Daftar sebagai pelanggan</h1>
            <p class="mt-2 text-sm leading-[21px] text-muted">Buat akun untuk melihat katalog produk UMKM.</p>

            <form method="POST" action="{{ route('register.store') }}" class="mt-8 space-y-5">
                @csrf

                <x-input label="Nama" name="name" placeholder="Masukkan nama" :value="old('name')" autofocus />
                <x-input label="Email" name="email" type="email" placeholder="Masukkan email" :value="old('email')" />
                <x-input label="Kata sandi" name="password" type="password" placeholder="Minimal 8 karakter" />
                <x-input label="Konfirmasi kata sandi" name="password_confirmation" type="password" placeholder="••••••••" />

                <x-button class="mt-1">Daftar</x-button>
            </form>

            <div class="mt-6 text-sm">
                <a href="{{ route('login') }}" class="block text-muted hover:text-primary">Sudah punya akun? <span class="font-semibold">Masuk</span></a>
            </div>
        </div>
    </div>
@endsection
