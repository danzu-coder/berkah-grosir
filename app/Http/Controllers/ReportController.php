<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\Customer;
use App\Models\Invoice;
use App\Models\Product;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class ReportController extends Controller
{
    public function dashboard()
    {
        $today = Invoice::whereDate('tanggal_faktur', today());
        $trend = collect(range(6, 0))->mapWithKeys(fn ($i) => [today()->subDays($i)->format('d/m') => (int) Invoice::whereDate('tanggal_faktur', today()->subDays($i))->sum('grand_total')]);

        return view('dashboard', [
            'omset' => (clone $today)->sum('grand_total'), 'jumlah' => $today->count(),
            'piutang' => Invoice::sum('sisa_piutang'),
            'kritis' => Product::whereRaw('stok_gudang <= stok_minimum * 1.2')->get(),
            'trend' => $trend, 'recent' => Invoice::with('customer')->latest('id')->take(8)->get(),
        ]);
    }

    public function index(Request $r)
    {
        $f = $r->validate(['dari' => 'nullable|date', 'sampai' => 'nullable|date', 'customer_id' => 'nullable|integer',
            'status' => 'nullable|in:lunas,tempo,sebagian', 'category_id' => 'nullable|integer', 'export' => 'nullable|in:csv']);
        $cat = $f['category_id'] ?? null;
        $rows = Invoice::with('customer', 'details.product')
            ->when($f['dari'] ?? null, fn ($q, $v) => $q->whereDate('tanggal_faktur', '>=', $v))
            ->when($f['sampai'] ?? null, fn ($q, $v) => $q->whereDate('tanggal_faktur', '<=', $v))
            ->when($f['customer_id'] ?? null, fn ($q, $v) => $q->where('customer_id', $v))
            ->when($f['status'] ?? null, fn ($q, $v) => $v === 'tempo' ? $q->where('sisa_piutang', '>', 0) : $q->where('status_bayar', $v))
            ->when($cat, fn ($q) => $q->whereHas('details.product', fn ($p) => $p->where('category_id', $cat)))
            ->orderBy('id')->get();
        // Nilai per faktur; bila difilter kategori, diskon dan piutang dibagi proporsional
        foreach ($rows as $inv) {
            $lines = $cat ? $inv->details->filter(fn ($l) => $l->product->category_id == $cat) : $inv->details;
            $porsi = $inv->total_subtotal ? $lines->sum('subtotal') / $inv->total_subtotal : 0;
            $inv->jumlah_item = $lines->count();
            $inv->nilai = $cat ? (int) round($inv->grand_total * $porsi) : $inv->grand_total;
            $inv->nilai_sisa = $cat ? (int) round($inv->sisa_piutang * $porsi) : $inv->sisa_piutang;
        }
        if (($f['export'] ?? null) === 'csv') {
            return $this->csv($rows);
        }
        $kotor = $hpp = $diskon = 0;
        foreach ($rows as $inv) {
            $lines = $cat ? $inv->details->filter(fn ($l) => $l->product->category_id == $cat) : $inv->details;
            $sub = $lines->sum('subtotal');
            $kotor += $sub;
            $hpp += $lines->sum(fn ($l) => $l->harga_pokok * $l->kuantiti);
            $diskon += $inv->total_subtotal ? $inv->diskon * $sub / $inv->total_subtotal : 0;
        }

        return view('laporan', ['rows' => $rows, 'f' => $f, 'kotor' => $kotor, 'hpp' => $hpp, 'laba' => $kotor - $diskon - $hpp,
            'jatuh' => $rows->filter(fn ($i) => $i->sisa_piutang && $i->tanggal_jatuh_tempo?->lte(today()))->sum('nilai_sisa'),
            'customers' => Customer::all(), 'categories' => Category::all()]);
    }

    private function csv($rows)
    {
        return response()->streamDownload(function () use ($rows) {
            $out = fopen('php://output', 'w');
            fputcsv($out, ['No. Faktur', 'Tanggal', 'Toko', 'Total Item', 'Grand Total', 'Pembayaran', 'Jatuh Tempo', 'Status']);
            foreach ($rows as $i) {
                $nama = $i->customer->nama_toko ?? 'Pembeli Umum';
                if (preg_match('/^[=+\-@]/', $nama)) {
                    $nama = "'".$nama;
                }
                fputcsv($out, [$i->no_faktur, $i->tanggal_faktur->format('Y-m-d'), $nama, $i->jumlah_item, $i->nilai,
                    $i->jenis_transaksi, $i->tanggal_jatuh_tempo?->format('Y-m-d'), $i->status_bayar]);
            }
            fclose($out);
        }, 'laporan-penjualan.csv', ['Content-Type' => 'text/csv']);
    }

    public function stock()
    {
        return view('stok', ['rows' => DB::table('stock_movements')->join('products', 'products.id', '=', 'product_id')
            ->select('stock_movements.*', 'nama_produk', 'satuan')->orderByDesc('stock_movements.id')->paginate(30)]);
    }
}
