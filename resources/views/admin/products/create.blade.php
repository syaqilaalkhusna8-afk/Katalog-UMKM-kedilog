@extends('layouts.admin')

@section('title', 'Tambah produk')

@section('content')
    <x-page-title title="Tambah produk" subtitle="Isi informasi produk dan unggah foto sebelum menyimpan." />

    <form method="POST" action="{{ route('admin.products.store') }}" enctype="multipart/form-data">
        @include('admin.products._form', ['product' => null])
    </form>
@endsection
