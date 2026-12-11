@extends('layouts.admin')

@section('title', 'Catat transaksi')

@section('content')
    <x-page-title title="Catat transaksi" subtitle="Penjualan dicatat manual setelah pemesanan melalui WhatsApp." />

    <form method="POST" action="{{ route('admin.transactions.store') }}">
        @include('admin.transactions._form', ['transaction' => null])
    </form>
@endsection
