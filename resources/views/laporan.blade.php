@extends('layout')

@section('isi')
    <h2>Laporan penjualan</h2>
    <p>
        Periode: {{ empty($f['dari']) ? 'awal' : \Carbon\Carbon::parse($f['dari'])->format('d/m/Y') }}
        s.d. {{ empty($f['sampai']) ? 'sekarang' : \Carbon\Carbon::parse($f['sampai'])->format('d/m/Y') }}
    </p>

    <form class="box grid noprint">
        <label>
            Dari
            <input type="date" name="dari" value="{{ $f['dari'] ?? '' }}">
        </label>
        <label>
            Sampai
            <input type="date" name="sampai" value="{{ $f['sampai'] ?? '' }}">
        </label>
        <label>
            Toko
            <select name="customer_id">
                <option value="">Semua</option>
                @foreach ($customers as $c)
                    <option value="{{ $c->id }}" @selected(($f['customer_id'] ?? '') == $c->id)>{{ $c->nama_toko }}</option>
                @endforeach
            </select>
        </label>
        <label>
            Status
            <select name="status">
                <option value="">Semua</option>
                @foreach (['lunas', 'tempo', 'sebagian'] as $s)
                    <option value="{{ $s }}" @selected(($f['status'] ?? '') == $s)>{{ $s === 'tempo' ? 'tempo (semua belum lunas)' : $s }}</option>
                @endforeach
            </select>
        </label>
        <label>
            Kategori
            <select name="category_id">
                <option value="">Semua</option>
                @foreach ($categories as $c)
                    <option value="{{ $c->id }}" @selected(($f['category_id'] ?? '') == $c->id)>{{ $c->nama_kategori }}</option>
                @endforeach
            </select>
        </label>
             <div class="form-actions" style="grid-column: span 2; align-self: end;">
                <button>Terapkan</button>
                <button name="export" value="csv">Ekspor CSV</button>
                <button type="button" onclick="window.print()">Cetak / PDF</button>
            </div>
    </form>

    @php
        $ringkasan = ['Penjualan kotor' => $kotor, 'Piutang jatuh tempo' => $jatuh];

        if (auth()->user()->isAdmin()) {
            $ringkasan += ['Estimasi HPP' => $hpp, 'Estimasi laba kotor' => $laba];
        }
    @endphp

    <div class="grid">
        @foreach ($ringkasan as $k => $v)
            <div class="box">
                {{ $k }}
                <div class="num">Rp {{ number_format($v, 0, ',', '.') }}</div>
            </div>
        @endforeach
    </div>

    <div class="scroll">
        <table>
            <tr>
                <th>No. faktur</th>
                <th>Tanggal</th>
                <th>Toko</th>
                <th>Item</th>
                <th>{{ ($f['category_id'] ?? null) ? 'Nilai kategori' : 'Grand total' }}</th>
                <th>Pembayaran</th>
                <th>Jatuh tempo</th>
                <th>Status</th>
            </tr>
            @foreach ($rows as $i)
                <tr>
                    <td>{{ $i->no_faktur }}</td>
                    <td>{{ $i->tanggal_faktur->format('d/m/Y') }}</td>
                    <td>{{ $i->customer->nama_toko ?? 'Pembeli Umum' }}</td>
                    <td>{{ $i->jumlah_item }}</td>
                    <td>{{ number_format($i->nilai, 0, ',', '.') }}</td>
                    <td>{{ $i->jenis_transaksi }}</td>
                    <td>{{ $i->tanggal_jatuh_tempo?->format('d/m/Y') ?? '-' }}</td>
                    <td>{{ $i->status_bayar }}</td>
                </tr>
            @endforeach
        </table>
    </div>
@endsection
