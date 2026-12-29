@extends('layout')

@section('isi')
    <p class="noprint">
        <button onclick="window.print()">Cetak faktur dan surat jalan</button>
    </p>

    @php
        // [judul, penerima rangkap, tampilkan harga]
        $rangkap = [
            ['Faktur Penjualan', 'Pembeli', true],
            ['Faktur Penjualan', 'Arsip toko', true],
            ['Surat Jalan', 'Supir', false],
            ['Surat Jalan', 'Pembeli', false],
        ];
    @endphp

    @foreach ($rangkap as [$judul, $untuk, $harga])
        <div class="box page {{ $loop->first ? '' : 'salinan' }}">
            <h2>{{ $judul }} (rangkap: {{ $untuk }})</h2>
            <p>
                <strong>Toko Berkah Grosir</strong><br>
                {{ $inv->no_faktur }}, {{ $inv->tanggal_faktur->format('d/m/Y') }}<br>
                Kepada: {{ $inv->customer->nama_toko ?? 'Pembeli Umum' }} {{ $inv->customer->alamat ?? '' }}<br>
                Petugas: {{ $inv->user->name }}
            </p>

            <div class="scroll">
                <table>
                    <tr>
                        <th>Barang</th>
                        <th>Qty</th>
                        <th>Satuan</th>
                        @if ($harga)
                            <th>Harga</th>
                            <th>Subtotal</th>
                        @endif
                    </tr>
                    @foreach ($inv->details as $l)
                        <tr>
                            <td>{{ $l->product->nama_produk }}</td>
                            <td>{{ $l->kuantiti }}</td>
                            <td>{{ $l->satuan }}</td>
                            @if ($harga)
                                <td>{{ number_format($l->harga_satuan, 0, ',', '.') }}</td>
                                <td>{{ number_format($l->subtotal, 0, ',', '.') }}</td>
                            @endif
                        </tr>
                    @endforeach
                </table>
            </div>

            @if ($harga)
                <p>
                    Diskon: Rp {{ number_format($inv->diskon, 0, ',', '.') }}<br>
                    <strong>Total: Rp {{ number_format($inv->grand_total, 0, ',', '.') }}</strong><br>
                    Dibayar: Rp {{ number_format($inv->dibayar, 0, ',', '.') }}<br>
                    Sisa: Rp {{ number_format($inv->sisa_piutang, 0, ',', '.') }}
                    ({{ $inv->status_bayar }}@if ($inv->tanggal_jatuh_tempo), jatuh tempo {{ $inv->tanggal_jatuh_tempo->format('d/m/Y') }}@endif)
                </p>
            @endif

            <p style="margin-top:50px">Pengirim: ____________ &nbsp; Penerima: ____________</p>
        </div>
    @endforeach

    <style>
        @media screen {
            .salinan { display: none }
        }
    </style>

    @if ($inv->sisa_piutang)
        <form method="post" action="/faktur/{{ $inv->id }}/bayar" class="box noprint">
            @csrf
            <h3>Catat pelunasan</h3>
            <input type="number" name="jumlah" min="1" max="{{ $inv->sisa_piutang }}" placeholder="Jumlah (Rp)" required>
            <select name="metode">
                <option value="tunai">Tunai</option>
                <option value="transfer">Transfer</option>
            </select>
            <button>Simpan pembayaran</button>
        </form>
    @endif

    @if ($payments->count())
        <div class="box noprint">
            <h3>Riwayat pembayaran</h3>
            @foreach ($payments as $p)
                <div>{{ $p->created_at }}: Rp {{ number_format($p->jumlah, 0, ',', '.') }} ({{ $p->metode }})</div>
            @endforeach
        </div>
    @endif
@endsection
