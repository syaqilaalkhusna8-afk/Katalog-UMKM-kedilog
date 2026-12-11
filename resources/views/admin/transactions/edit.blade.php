@extends('layouts.admin')

@section('title', 'Ubah transaksi')

@section('content')
    <x-page-title title="Ubah transaksi" subtitle="Perubahan jumlah menghitung ulang stok berdasarkan selisih." />

    <form method="POST" action="{{ route('admin.transactions.update', $transaction) }}">
        @method('PUT')
        @include('admin.transactions._form')
    </form>
@endsection
