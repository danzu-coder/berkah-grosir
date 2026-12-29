@extends('layout')

@section('isi')
    <h2>Mutasi stok</h2>

    <div class="scroll">
        <table>
            <tr>
                <th>Waktu</th>
                <th>Barang</th>
                <th>Perubahan</th>
                <th>Stok akhir</th>
                <th>Keterangan</th>
            </tr>
            @foreach ($rows as $m)
                <tr>
                    <td>{{ $m->created_at }}</td>
                    <td>{{ $m->nama_produk }}</td>
                    <td>{{ $m->jumlah }} {{ $m->satuan }}</td>
                    <td>{{ $m->stok_akhir }}</td>
                    <td>{{ $m->keterangan }}</td>
                </tr>
            @endforeach
        </table>
    </div>

    @include('partials.pagination')
@endsection
