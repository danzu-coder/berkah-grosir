<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\Customer;
use App\Models\Product;
use App\Models\User;
use Illuminate\Database\QueryException;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

class MasterController extends Controller
{
    private function config(string $type, $id = null): array
    {
        return match ($type) {
            'kategori' => [Category::class, ['nama_kategori' => ['Nama kategori', "required|max:100|unique:product_categories,nama_kategori,$id|string"]]],
            'pelanggan' => [Customer::class, [
                'nama_toko' => ['Nama toko', 'required|max:100|string'], 'nama_pemilik' => ['Pemilik', 'nullable|max:100|string'],
                'no_hp' => ['No. HP', 'nullable|max:20|string'], 'alamat' => ['Alamat', 'nullable|max:200|string'],
                'plafon_kredit' => ['Plafon kredit', 'required|integer|min:0|max:1000000000000']]],
            'produk' => [Product::class, [
                'category_id' => ['Kategori', 'required|exists:product_categories,id'],
                'kode_sku' => ['SKU', "required|max:30|unique:products,kode_sku,$id|string"],
                'nama_produk' => ['Nama produk', 'required|max:100|string'], 'satuan' => ['Satuan dasar (ecer)', 'required|max:30|string'],
                'harga_pokok' => ['Harga pokok per satuan dasar', 'required|integer|min:0|max:1000000000000'],
                'harga_grosir' => ['Harga ecer (per satuan dasar)', 'required|integer|min:0|max:1000000000000'],
                'stok_gudang' => ['Stok (satuan dasar)', 'required|integer|min:0|max:1000000'],
                'stok_minimum' => ['Stok minimum', 'required|integer|min:0|max:1000000'],
                'satuan_besar' => ['Satuan besar', 'nullable|max:30|required_with:isi_besar,harga_besar|string'],
                'isi_besar' => ['Isi satuan besar', 'nullable|integer|min:2|required_with:satuan_besar|max:1000000'],
                'harga_besar' => ['Harga grosir (per satuan besar)', 'nullable|integer|min:0|required_with:satuan_besar|max:1000000000000']]],
            'user' => [User::class, [
                'name' => ['Nama lengkap', 'required|max:100|string'],
                'username' => ['Username', "required|alpha_dash|max:50|unique:users,username,$id|string"],
                'email' => ['Email', "required|email|max:100|unique:users,email,$id|string"],
                'role' => ['Role (admin/kasir)', 'required|in:admin,kasir|string'],
                'password' => ['Password', ($id ? 'nullable' : 'required').'|string|min:8|max:72']]],
            default => abort(404),
        };
    }

    public function index(Request $r, string $type)
    {
        [$model, $fields] = $this->config($type);

        return view('master.index', ['type' => $type, 'fields' => $fields, 'rows' => $model::orderBy('id')->get(),
            'edit' => is_numeric($r->query('edit')) ? $model::findOrFail($r->query('edit')) : null, 'categories' => Category::all()]);
    }

    public function save(Request $r, string $type, ?int $id = null)
    {
        [$model, $fields] = $this->config($type, $id);
        $data = $r->validate(array_map(fn ($f) => $f[1], $fields));
        if ($type === 'user') {
            if (empty($data['password'])) {
                unset($data['password']);
            }
            if ($id === $r->user()->id && $data['role'] !== 'admin') {
                return back()->with('warn', 'Anda tidak bisa menurunkan role sendiri.');
            }
        }
        DB::transaction(function () use ($r, $type, $model, $id, $data) {
            $row = $id ? $model::lockForUpdate()->findOrFail($id) : new $model;
            $old = (int) $row->stok_gudang;
            if ($type === 'produk' && $id && (! is_numeric($r->input('stok_lama')) || (int) $r->input('stok_lama') !== $old)) {
                throw ValidationException::withMessages(['stok_gudang' => 'Stok sudah berubah sejak form dibuka. Muat ulang halaman.']);
            }
            $row->fill($data)->save();
            // Agar admin yang mengganti password sendiri tidak ikut ter-logout
            if ($type === 'user' && $id === $r->user()->id) {
                Auth::setUser($row);
            }
            if ($type === 'produk' && $old !== (int) $row->stok_gudang) {
                DB::table('stock_movements')->insert(['product_id' => $row->id, 'jumlah' => $row->stok_gudang - $old,
                    'stok_akhir' => $row->stok_gudang, 'keterangan' => $id ? 'Koreksi stok' : 'Stok awal',
                    'user_id' => $r->user()->id, 'created_at' => now(), 'updated_at' => now()]);
            }
        });

        return redirect("/master/$type")->with('ok', 'Data tersimpan.');
    }

    public function destroy(Request $r, string $type, int $id)
    {
        [$model] = $this->config($type);
        if ($type === 'user' && $id === $r->user()->id) {
            return back()->with('warn', 'Tidak bisa menghapus akun sendiri.');
        }
        try {
            $model::findOrFail($id)->delete();
        } catch (QueryException) {
            return back()->with('warn', 'Data sudah dipakai, tidak bisa dihapus.');
        }

        return back()->with('ok', 'Data dihapus.');
    }
}
