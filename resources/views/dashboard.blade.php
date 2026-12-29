@extends('layout') @section('isi')
<p><a class="btn" href="/faktur/baru">Buat faktur baru</a></p>
<div class="grid">
    @foreach(['Omset hari ini'=>'Rp '.number_format($omset,0,',','.'),'Faktur hari ini'=>$jumlah,'Piutang belum tertagih'=>'Rp '.number_format($piutang,0,',','.'),'Komoditas stok kritis'=>$kritis->count()] as $k=>$v)
    <div class="box">{{ $k }}
        <div class="num">{{ $v }}</div>
    </div>@endforeach
</div>
<div class="box">
    <h3>Penjualan 7 hari terakhir</h3>
    @foreach($trend as $hari=>$nilai)<div>{{ $hari }}: Rp {{ number_format($nilai,0,',','.') }}
        <div class="bar" style="width:{{ $nilai / max(1,$trend->max()) * 100 }}%"></div>
    </div>@endforeach
</div>
@if($kritis->count())<div class="box">
    <h3>Perlu dipesan ulang</h3>@foreach($kritis as $p)<div>{{ $p->nama_produk }}: {{ $p->stok_gudang }} {{ $p->satuan }}</div>@endforeach
</div>@endif
<h3>Transaksi terbaru</h3>@include('faktur.table',['rows'=>$recent])
@endsection