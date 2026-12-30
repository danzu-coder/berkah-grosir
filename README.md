# Toko Berkah Grosir
Faktur penjualan dan distribusi grosir sembako.


## Akun uji coba (hanya untuk demo)
| Role | Username | Password |
|---|---|---|
| Admin | admin | admin123 |
| Kasir | kasir | kasir123 |

## Tech Stack
PHP 8.3+, Laravel 13, MySQL, Blade, CSS, JavaScript

## Instalasi
1. `git clone https://github.com/danzu-coder/berkah-grosir.git`
2. `cd berkah-grosir`
3. `composer install`
4. `cp .env.example .env`
5. `php artisan key:generate`
6. Buat database MySQL `berkah_grosir`, sesuaikan `DB_*` di `.env`
7. `php artisan migrate --seed` (membuat tabel, akun uji, dan data contoh)
8. `php artisan serve`, lalu buka http://127.0.0.1:8000

## Catatan
- Diskon kasir dibatasi `DISKON_MAKS_KASIR` persen (default 5).
- Jalankan pengujian dengan `php artisan test`.
- Stok disimpan dalam satuan dasar; satuan besar dikonversi dengan kolom `isi_besar`.
- Ekspor PDF memakai tombol "Cetak / PDF" (Simpan sebagai PDF di browser).


## Manga UI refresh
Tampilan antarmuka diperbarui dengan tema manga hitam-putih-merah, sidebar responsif, kartu statistik bergaya panel komik, dan halaman login khusus. Perubahan ini berfokus pada Blade/CSS; route dan alur backend tidak diubah.

## Fitur
- Login dengan dua role (admin dan kasir), password di-hash Bcrypt, percobaan login dibatasi.
- Dashboard: 4 indikator, grafik 7 hari, transaksi terbaru, stok kritis.
- Faktur multi-satuan: nomor otomatis, cek stok, peringatan plafon kredit, cicilan, cetak faktur dan surat jalan.
- Laporan: filter tanggal, toko, status, kategori; ekspor CSV dan PDF.

## Struktur Folder
- `app/Http/Controllers` : logika login, faktur, master data, laporan
- `app/Models` : model Eloquent
- `database/migrations`, `database/seeders` : skema dan data awal
- `resources/views` : tampilan Blade
- `tests/Feature` : pengujian alur utama
