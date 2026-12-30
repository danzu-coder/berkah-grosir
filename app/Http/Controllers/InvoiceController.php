<?php

namespace App\Http\Controllers;

use App\Models\Customer;
use App\Models\Invoice;
use App\Models\Product;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

class InvoiceController extends Controller
{
    public function index()
    {
        return view('faktur.index', ['rows' => Invoice::with('customer')->latest('id')->paginate(20)]);
    }

    public function create()
    {
        return view('faktur.create', ['customers' => Customer::orderBy('nama_toko')->get(), 'products' => Product::orderBy('nama_produk')->get(['id', 'nama_produk', 'satuan', 'satuan_besar', 'isi_besar', 'harga_grosir', 'harga_besar', 'stok_gudang'])]);
    }

    public function store(Request $r)
    {
        $d = $r->validate([
            'form_token' => 'required|uuid',
            'customer_id' => 'nullable|exists:customers,id|required_if:jenis_transaksi,tempo',
            'jenis_transaksi' => 'required|in:tunai,tempo',
            'tanggal_jatuh_tempo' => 'nullable|date|after_or_equal:today|required_if:jenis_transaksi,tempo',
            'metode' => 'required|in:tunai,transfer',
            'diskon' => 'nullable|integer|min:0|max:1000000000000',
            'dibayar' => 'nullable|integer|min:0|max:1000000000000',
            'items' => 'required|array|min:1',
            'items.*.product_id' => 'required|exists:products,id',
            'items.*.unit' => 'required|in:dasar,besar',
            'items.*.qty' => 'required|integer|min:1|max:100000',
        ]);
        // Satu form hanya boleh menghasilkan satu faktur
        $kunci = 'faktur:'.$d['form_token'];
        if (! Cache::add($kunci, true, now()->addDay())) {
            return redirect('/faktur')->with('warn', 'Form ini sudah dikirim. Cek daftar faktur.');
        }
        try {
            [$invoice, $warning] = DB::transaction(function () use ($d, $r) {
                $customer = empty($d['customer_id']) ? null : Customer::lockForUpdate()->find($d['customer_id']);
                $products = Product::whereIn('id', array_column($d['items'], 'product_id'))->orderBy('id')->lockForUpdate()->get()->keyBy('id');
                $lines = [];
                $need = [];
                $subtotal = 0;
                foreach ($d['items'] as $item) {
                    $p = $products[$item['product_id']];
                    $big = $item['unit'] === 'besar';
                    if ($big && ! $p->satuan_besar) {
                        throw ValidationException::withMessages(['items' => "$p->nama_produk tidak punya satuan besar."]);
                    }
                    $isi = $big ? $p->isi_besar : 1;
                    $harga = $big ? $p->harga_besar : $p->harga_grosir;
                    $need[$p->id] = ($need[$p->id] ?? 0) + $isi * $item['qty'];
                    $lines[] = ['product_id' => $p->id, 'satuan' => $big ? $p->satuan_besar : $p->satuan, 'isi' => $isi,
                        'harga_satuan' => $harga, 'harga_pokok' => $p->harga_pokok * $isi,
                        'kuantiti' => $item['qty'], 'subtotal' => $harga * $item['qty']];
                    $subtotal += $harga * $item['qty'];
                }
                foreach ($need as $id => $qty) {
                    $p = $products[$id];
                    if ($qty > $p->stok_gudang) {
                        throw ValidationException::withMessages(['items' => "Stok $p->nama_produk kurang: tersedia $p->stok_gudang $p->satuan, diminta $qty."]);
                    }
                }
                $diskon = (int) ($d['diskon'] ?? 0);
                if ($diskon > $subtotal) {
                    throw ValidationException::withMessages(['diskon' => 'Diskon melebihi subtotal.']);
                }
                $maks = intdiv($subtotal * config('grosir.diskon_maks_kasir'), 100);
                if (! $r->user()->isAdmin() && $diskon > $maks) {
                    throw ValidationException::withMessages(['diskon' => 'Diskon kasir maksimal Rp '.number_format($maks, 0, ',', '.').'.']);
                }
                $total = $subtotal - $diskon;
                $tempo = $d['jenis_transaksi'] === 'tempo';
                $bayar = $tempo ? (int) ($d['dibayar'] ?? 0) : $total;
                if ($bayar > $total) {
                    throw ValidationException::withMessages(['dibayar' => 'DP melebihi total faktur.']);
                }
                $sisa = $total - $bayar;
                $warning = null;
                if ($sisa && $customer && $customer->piutang() + $sisa > $customer->plafon_kredit) {
                    $warning = "Peringatan: piutang $customer->nama_toko melampaui plafon kredit.";
                }
                $today = today()->toDateString();
                DB::table('invoice_counters')->insertOrIgnore(['tanggal' => $today, 'urut' => 0]);
                $urut = DB::table('invoice_counters')->where('tanggal', $today)->lockForUpdate()->value('urut') + 1;
                DB::table('invoice_counters')->where('tanggal', $today)->update(['urut' => $urut]);
                $inv = Invoice::create([
                    'no_faktur' => sprintf('FAK-GRO-%s-%04d', today()->format('Ymd'), $urut),
                    'customer_id' => $customer?->id, 'jenis_transaksi' => $d['jenis_transaksi'], 'tanggal_faktur' => $today,
                    'tanggal_jatuh_tempo' => $tempo ? $d['tanggal_jatuh_tempo'] : null,
                    'total_subtotal' => $subtotal, 'diskon' => $diskon, 'grand_total' => $total, 'dibayar' => $bayar,
                    'sisa_piutang' => $sisa, 'status_bayar' => $sisa === 0 ? 'lunas' : ($bayar ? 'sebagian' : 'tempo'),
                    'metode' => $d['metode'], 'user_id' => $r->user()->id,
                ]);
                $inv->details()->createMany($lines);
                if ($tempo && $bayar) {
                    DB::table('payments')->insert(['invoice_id' => $inv->id, 'jumlah' => $bayar, 'metode' => $d['metode'], 'user_id' => $r->user()->id, 'created_at' => now(), 'updated_at' => now()]);
                }
                foreach ($need as $id => $qty) {
                    $p = $products[$id];
                    $p->decrement('stok_gudang', $qty);
                    DB::table('stock_movements')->insert(['product_id' => $id, 'jumlah' => -$qty, 'stok_akhir' => $p->stok_gudang,
                        'keterangan' => $inv->no_faktur, 'user_id' => $r->user()->id, 'created_at' => now(), 'updated_at' => now()]);
                }

                return [$inv, $warning];
            }, 3);
        } catch (\Throwable $e) {
            Cache::forget($kunci);
            throw $e;
        }

        return redirect()->route('faktur.show', $invoice)->with('ok', "Faktur $invoice->no_faktur tersimpan.")->with('warn', $warning);
    }

    public function show(Invoice $invoice)
    {
        $invoice->load('details.product', 'customer', 'user');

        return view('faktur.show', ['inv' => $invoice, 'payments' => DB::table('payments')->where('invoice_id', $invoice->id)->get()]);
    }

    public function pay(Request $r, Invoice $invoice)
    {
        $d = $r->validate(['jumlah' => 'required|integer|min:1', 'metode' => 'required|in:tunai,transfer']);
        DB::transaction(function () use ($d, $r, $invoice) {
            $inv = Invoice::lockForUpdate()->find($invoice->id);
            if ($d['jumlah'] > $inv->sisa_piutang) {
                throw ValidationException::withMessages(['jumlah' => 'Pembayaran melebihi sisa piutang.']);
            }
            $sisa = $inv->sisa_piutang - $d['jumlah'];
            $inv->update(['dibayar' => $inv->dibayar + $d['jumlah'], 'sisa_piutang' => $sisa, 'status_bayar' => $sisa ? 'sebagian' : 'lunas']);
            DB::table('payments')->insert($d + ['invoice_id' => $inv->id, 'user_id' => $r->user()->id, 'created_at' => now(), 'updated_at' => now()]);
        }, 3);

        return back()->with('ok', 'Pembayaran dicatat.');
    }
}
