# Toko Berkah Grosir
Faktur penjualan dan distribusi grosir sembako.

**Tech stack:** PHP 8.3+, Laravel 13, Blade, CSS dan JavaScript polos, MySQL (atau SQLite).

## Instalasi
1. `composer install`
2. `cp .env.example .env` lalu `php artisan key:generate`
3. Buat database MySQL `berkah_grosir`, sesuaikan `DB_*` di `.env`
4. `php artisan migrate --seed`
5. `php artisan serve`, buka http://127.0.0.1:8000

## Akun uji coba (hanya untuk demo)
| Role | Username | Password |
|---|---|---|
| Admin | admin | admin123 |
| Kasir | kasir | kasir123 |

## Catatan
- Stok disimpan dalam satuan dasar; satuan besar dikonversi dengan kolom `isi_besar`.
- Ekspor PDF memakai tombol "Cetak / PDF" (Simpan sebagai PDF di browser).
