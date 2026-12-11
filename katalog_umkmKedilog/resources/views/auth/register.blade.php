@extends('layouts.public')

@section('title', 'Daftar')

@section('content')
    <div class="mx-auto max-w-md rounded-xl bg-white p-8 shadow-sm ring-1 ring-gray-200">
        <h1 class="mb-6 text-xl font-semibold">Daftar akun pelanggan</h1>

        <form method="POST" action="{{ route('register.store') }}" class="space-y-4">
            @csrf
            <x-input label="Nama" name="name" :value="old('name')" autofocus />
            <x-input label="Email" name="email" type="email" :value="old('email')" />
            <x-input label="Kata sandi" name="password" type="password" />
            <x-input label="Konfirmasi kata sandi" name="password_confirmation" type="password" />
            <x-button class="w-full">Daftar</x-button>
        </form>

        <p class="mt-6 text-center text-sm text-gray-500">
            Sudah punya akun? <a href="{{ route('login') }}" class="text-indigo-700 hover:underline">Masuk</a>
        </p>
    </div>
@endsection
