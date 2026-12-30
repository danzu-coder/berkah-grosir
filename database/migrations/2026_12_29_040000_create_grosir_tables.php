<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('customers', function (Blueprint $t) {
            $t->id();
            $t->string('nama_toko');
            $t->string('nama_pemilik')->nullable();
            $t->string('no_hp')->nullable();
            $t->string('alamat')->nullable();
            $t->unsignedBigInteger('plafon_kredit')->default(0);
            $t->timestamps();
        });
        Schema::create('product_categories', function (Blueprint $t) {
            $t->id();
            $t->string('nama_kategori')->unique();
            $t->timestamps();
        });
        Schema::create('products', function (Blueprint $t) {
            $t->id();
            $t->foreignId('category_id')->constrained('product_categories');
            $t->string('kode_sku')->unique();
            $t->string('nama_produk');
            $t->string('satuan');
            $t->unsignedBigInteger('harga_pokok');
            $t->unsignedBigInteger('harga_grosir');
            $t->unsignedInteger('stok_gudang')->default(0);
            $t->unsignedInteger('stok_minimum')->default(0);
            $t->string('satuan_besar')->nullable();
            $t->unsignedInteger('isi_besar')->nullable();
            $t->unsignedBigInteger('harga_besar')->nullable();
            $t->timestamps();
        });
        Schema::create('sales_invoices', function (Blueprint $t) {
            $t->id();
            $t->string('no_faktur')->unique();
            $t->foreignId('customer_id')->nullable()->constrained();
            $t->string('jenis_transaksi');
            $t->date('tanggal_faktur')->index();
            $t->date('tanggal_jatuh_tempo')->nullable();
            foreach (['total_subtotal', 'diskon', 'grand_total', 'dibayar', 'sisa_piutang'] as $c) {
                $t->unsignedBigInteger($c);
            }
            $t->string('status_bayar');
            $t->string('metode');
            $t->foreignId('user_id')->constrained();
            $t->timestamps();
        });
        Schema::create('sales_invoice_details', function (Blueprint $t) {
            $t->id();
            $t->foreignId('invoice_id')->constrained('sales_invoices')->cascadeOnDelete();
            $t->foreignId('product_id')->constrained();
            $t->string('satuan');
            $t->unsignedInteger('isi');
            $t->unsignedBigInteger('harga_satuan');
            $t->unsignedBigInteger('harga_pokok');
            $t->unsignedInteger('kuantiti');
            $t->unsignedBigInteger('subtotal');
            $t->timestamps();
        });
        Schema::create('stock_movements', function (Blueprint $t) {
            $t->id();
            $t->foreignId('product_id')->constrained();
            $t->integer('jumlah');
            $t->unsignedInteger('stok_akhir');
            $t->string('keterangan');
            $t->foreignId('user_id')->constrained();
            $t->timestamps();
        });
        Schema::create('payments', function (Blueprint $t) {
            $t->id();
            $t->foreignId('invoice_id')->constrained('sales_invoices');
            $t->unsignedBigInteger('jumlah');
            $t->string('metode');
            $t->foreignId('user_id')->constrained();
            $t->timestamps();
        });
        Schema::create('invoice_counters', function (Blueprint $t) {
            $t->date('tanggal')->primary();
            $t->unsignedInteger('urut')->default(0);
        });
    }

    public function down(): void
    {
        foreach (['invoice_counters', 'payments', 'stock_movements', 'sales_invoice_details', 'sales_invoices', 'products', 'product_categories', 'customers'] as $n) {
            Schema::dropIfExists($n);
        }
    }
};
