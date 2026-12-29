@extends('layout') @section('isi')
<h2>Faktur penjualan</h2><p><a class="btn" href="/faktur/baru">Buat faktur baru</a></p>@include('faktur.table')
<p>@if($rows->previousPageUrl())<a href="{{ $rows->previousPageUrl() }}">Sebelumnya</a>@endif @if($rows->nextPageUrl())<a href="{{ $rows->nextPageUrl() }}">Berikutnya</a>@endif</p>
@endsection
