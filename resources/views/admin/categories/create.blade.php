@extends('layouts.admin')

@section('title', 'Tambah Kategori')

@section('content')
    <h1 class="mb-6 text-2xl font-semibold">Tambah Kategori</h1>

    <form method="POST" action="{{ route('admin.categories.store') }}"
          class="max-w-md space-y-4 rounded-xl bg-white p-6 ring-1 ring-gray-200">
        @include('admin.categories._form', ['category' => null])
    </form>
@endsection
