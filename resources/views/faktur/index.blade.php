@extends('layout')

@section('isi')
    <h2>Faktur penjualan</h2>
    <p><a class="btn" href="/faktur/baru">Buat faktur baru</a></p>

    @include('faktur.table')
    @include('partials.pagination')
@endsection
