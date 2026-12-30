<?php

namespace Tests\Feature;

use App\Models\Customer;
use App\Models\Invoice;
use App\Models\Product;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Str;
use Tests\TestCase;

class GrosirTest extends TestCase
{
    use RefreshDatabase;

    protected $seed = true;

    private function user(string $name): User
    {
        return User::where('username', $name)->firstOrFail();
    }

    private function faktur(array $data = []): array
    {
        return $data + ['form_token' => (string) Str::uuid(), 'jenis_transaksi' => 'tunai', 'metode' => 'tunai',
            'items' => [['product_id' => Product::first()->id, 'unit' => 'dasar', 'qty' => 1]]];
    }

    public function test_kasir_tidak_menerima_harga_pokok(): void
    {
        $this->actingAs($this->user('kasir'))->get('/faktur/baru')->assertOk()->assertDontSee('harga_pokok');
    }

    public function test_form_yang_sama_hanya_membuat_satu_faktur(): void
    {
        $data = $this->faktur();
        $this->actingAs($this->user('kasir'))->post('/faktur', $data)->assertSessionHasNoErrors();
        $this->post('/faktur', $data);
        $this->assertSame(1, Invoice::count());
    }

    public function test_batas_diskon_kasir(): void
    {
        $this->actingAs($this->user('kasir'))->post('/faktur', $this->faktur(['diskon' => 70000]))->assertSessionHasErrors('diskon');
        $this->flushSession();
        $this->actingAs($this->user('admin'))->post('/faktur', $this->faktur(['diskon' => 70000]))->assertSessionHasNoErrors();
        $this->assertSame(1, Invoice::count());
    }

    public function test_stok_lama_tidak_menimpa_penjualan(): void
    {
        $p = Product::first();
        $form = $p->only(['category_id', 'kode_sku', 'nama_produk', 'satuan', 'harga_pokok', 'harga_grosir', 'stok_gudang', 'stok_minimum', 'satuan_besar', 'isi_besar', 'harga_besar'])
            + ['stok_lama' => $p->stok_gudang];
        $this->actingAs($this->user('kasir'))->post('/faktur', $this->faktur());
        $this->flushSession();
        $this->actingAs($this->user('admin'))->post("/master/produk/$p->id", $form)->assertSessionHasErrors('stok_gudang');
        $this->assertSame($p->stok_gudang - 1, (int) $p->fresh()->stok_gudang);
        $this->get("/master/produk?edit=$p->id")->assertOk();
    }

    public function test_dp_tercatat_filter_tempo_dan_cetak(): void
    {
        $data = $this->faktur(['jenis_transaksi' => 'tempo', 'customer_id' => Customer::first()->id,
            'tanggal_jatuh_tempo' => today()->addDays(14)->toDateString(), 'dibayar' => 1000]);
        $this->actingAs($this->user('kasir'))->post('/faktur', $data);
        $this->assertDatabaseHas('payments', ['jumlah' => 1000]);
        $inv = Invoice::first();
        $this->get('/laporan?status=tempo')->assertSee($inv->no_faktur);
        $this->get('/laporan?category_id='.Product::first()->category_id)->assertOk()->assertSee('Nilai kategori');
        $this->get('/laporan?export=csv')->assertOk();
        $this->get("/faktur/$inv->id")->assertSee('rangkap: Supir')->assertSee('Surat Jalan (rangkap: Pembeli)');
    }

    public function test_input_aneh_tidak_menyebabkan_error_500(): void
    {
        $this->actingAs($this->user('admin'));
        $this->post('/master/pelanggan', ['nama_toko' => ['x'], 'plafon_kredit' => 1])->assertSessionHasErrors('nama_toko');
        $this->post('/master/kategori', ['nama_kategori' => ['x']])->assertSessionHasErrors('nama_kategori');
        $this->get('/master/produk?edit[]=1')->assertOk();
        $this->post('/master/produk/abc')->assertNotFound();
    }

    public function test_admin_ganti_password_sendiri_tetap_login(): void
    {
        $a = $this->user('admin');
        $this->post('/login', ['username' => 'admin', 'password' => 'admin123']);
        $this->get('/dashboard')->assertHeader('X-Frame-Options', 'DENY');
        $this->post("/master/user/$a->id", ['name' => 'A', 'username' => 'admin', 'email' => $a->email, 'role' => 'admin', 'password' => 'passwordbaru1'])->assertSessionHasNoErrors();
        $this->get('/dashboard')->assertOk();
    }
}
