<div class="scroll">
    <table>
        <tr>
            <th>No. faktur</th>
            <th>Tanggal</th>
            <th>Toko</th>
            <th>Total</th>
            <th>Jatuh tempo</th>
            <th>Status</th>
        </tr>
        @forelse ($rows as $i)
            <tr>
                <td><a href="/faktur/{{ $i->id }}">{{ $i->no_faktur }}</a></td>
                <td>{{ $i->tanggal_faktur->format('d/m/Y') }}</td>
                <td>{{ $i->customer->nama_toko ?? 'Pembeli Umum' }}</td>
                <td>Rp {{ number_format($i->grand_total, 0, ',', '.') }}</td>
                <td>{{ $i->tanggal_jatuh_tempo?->format('d/m/Y') ?? '-' }}</td>
                <td>{{ ucfirst($i->status_bayar) }}</td>
            </tr>
        @empty
            <tr>
                <td colspan="6">Belum ada faktur.</td>
            </tr>
        @endforelse
    </table>
</div>
