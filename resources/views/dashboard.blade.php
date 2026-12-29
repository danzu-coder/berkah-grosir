@extends('layout')
@section('judul', 'Dashboard — Berkah Grosir')

@section('isi')
    @php
        // [label, nilai, ikon, kelas warna]
        $statistik = [
            ['Omset hari ini', 'Rp '.number_format($omset, 0, ',', '.'), '↗', 'red'],
            ['Faktur hari ini', $jumlah, '▤', 'accent'],
            ['Piutang belum tertagih', 'Rp '.number_format($piutang, 0, ',', '.'), '◷', ''],
            ['Komoditas stok kritis', $kritis->count(), '⚠', ''],
        ];
    @endphp

    <div class="page-heading">
        <div>
            <div class="eyebrow">STORY 01 / OVERVIEW</div>
            <h1>Dashboard</h1>
            <p>Ringkasan aktivitas bisnis hari ini. Tetap pantau setiap pergerakan.</p>
        </div>
        <a class="btn" href="/faktur/baru">＋ Buat Faktur</a>
    </div>

    <div class="grid">
        @foreach ($statistik as [$k, $v, $ico, $style])
            <div class="stat-card {{ $style }}">
                <div class="stat-icon">{{ $ico }}</div>
                <div class="stat-label">{{ $k }}</div>
                <div class="num">{{ $v }}</div>
            </div>
        @endforeach
    </div>

    <div class="page-heading" style="margin-top:28px">
        <div>
            <div class="eyebrow">CHAPTER / SALES PERFORMANCE</div>
            <h2>Penjualan 7 Hari Terakhir</h2>
        </div>
        <span class="pill">LIVE RECAP</span>
    </div>

    <div class="box">
        @foreach ($trend as $hari => $nilai)
            <div style="display:flex;justify-content:space-between;gap:12px;font-weight:700">
                <span>{{ $hari }}</span>
                <span>Rp {{ number_format($nilai, 0, ',', '.') }}</span>
            </div>
            <div class="bar" style="width:{{ $nilai / max(1, $trend->max()) * 100 }}%"></div>
        @endforeach
    </div>

    @if ($kritis->count())
        <div class="section-title">
            <h2>Perlu Dipesan Ulang</h2>
            <span class="pill">STOCK ALERT</span>
        </div>
        <div class="grid">
            @foreach ($kritis as $p)
                <div class="box" style="border-left:7px solid var(--red)">
                    <div class="eyebrow">LOW STOCK</div>
                    <h3>{{ $p->nama_produk }}</h3>
                    <strong>{{ $p->stok_gudang }} {{ $p->satuan }}</strong>
                    <span class="muted"> tersisa di gudang</span>
                </div>
            @endforeach
        </div>
    @endif

    <div class="section-title"><h2>Transaksi Terbaru</h2></div>
    @include('faktur.table', ['rows' => $recent])
@endsection
