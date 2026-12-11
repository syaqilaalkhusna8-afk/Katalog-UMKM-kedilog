@extends('layouts.admin')

@section('title', 'Detail dan ubah produk')

@section('content')
    <x-page-title title="Detail dan ubah produk" subtitle="Periksa data produk, ubah isian, lalu simpan perubahan." />

    <form method="POST" action="{{ route('admin.products.update', $product) }}" enctype="multipart/form-data">
        @method('PUT')
        @include('admin.products._form')
    </form>
@endsection
