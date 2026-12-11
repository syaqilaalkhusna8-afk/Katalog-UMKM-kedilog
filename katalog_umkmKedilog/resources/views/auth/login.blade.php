@extends('layouts.public')

@section('title', 'Masuk')

@section('content')
    <div class="mx-auto max-w-md rounded-xl bg-white p-8 shadow-sm ring-1 ring-gray-200">
        <h1 class="mb-6 text-xl font-semibold">Masuk</h1>

        @error('login')
            <x-alert type="danger" class="mb-4">{{ $message }}</x-alert>
        @enderror

        <form method="POST" action="{{ route('login.store') }}" class="space-y-4">
            @csrf
            <x-input label="Email" name="email" type="email" :value="old('email')" autofocus />
            <x-input label="Kata sandi" name="password" type="password" />
            <x-button class="w-full">Masuk</x-button>
        </form>

        <p class="mt-6 text-center text-sm text-gray-500">
            Belum punya akun? <a href="{{ route('register') }}" class="text-indigo-700 hover:underline">Daftar</a>
            · <a href="{{ route('admin.login') }}" class="text-indigo-700 hover:underline">Login admin</a>
        </p>
    </div>
@endsection
