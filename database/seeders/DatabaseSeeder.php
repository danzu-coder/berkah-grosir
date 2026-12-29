<?php
namespace Database\Seeders;
use App\Models\{Category, Customer, Product, User};
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        foreach ([['Administrator', 'admin', 'admin123'], ['Kasir Satu', 'kasir', 'kasir123']] as [$n, $u, $p]) {
            User::updateOrCreate(['username' => $u], ['name' => $n, 'email' => "$u@berkah.test", 'password' => $p, 'role' => $u]);
        }
        foreach ([
            ['Beras', 'BRS-01', 'Beras Rojolele', 'sak 5kg', 62000, 70000, 200, 40, 'sak 25kg', 5, 340000],
            ['Minyak', 'MYK-01', 'Minyak Sania 2L', 'pouch', 33000, 36000, 240, 48, 'dus', 12, 420000],
            ['Gula', 'GLA-01', 'Gula Pasir', 'kg', 15500, 17000, 500, 100, 'karung 50kg', 50, 830000],
            ['Tepung', 'TPG-01', 'Tepung Terigu', 'bungkus', 10000, 11500, 30, 36, 'dus', 12, 132000],
        ] as [$cat, $sku, $nama, $sat, $pokok, $harga, $stok, $min, $besar, $isi, $hbesar]) {
            Product::firstOrCreate(['kode_sku' => $sku], [
                'category_id' => Category::firstOrCreate(['nama_kategori' => $cat])->id, 'nama_produk' => $nama, 'satuan' => $sat,
                'harga_pokok' => $pokok, 'harga_grosir' => $harga, 'stok_gudang' => $stok, 'stok_minimum' => $min,
                'satuan_besar' => $besar, 'isi_besar' => $isi, 'harga_besar' => $hbesar]);
        }
        foreach ([['Warung Bu Sari', 5000000], ['Toko Maju Jaya', 10000000], ['Kios Pak Andi', 2000000]] as [$n, $plafon]) {
            Customer::firstOrCreate(['nama_toko' => $n], ['plafon_kredit' => $plafon]);
        }
    }
}
