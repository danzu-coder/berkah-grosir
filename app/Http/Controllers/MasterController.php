<?php
namespace App\Http\Controllers;
use App\Models\{Category, Customer, Product, User};
use Illuminate\Database\QueryException;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class MasterController extends Controller
{
    private function config(string $type, $id = null): array
    {
        return match ($type) {
            'kategori' => [Category::class, ['nama_kategori' => ['Nama kategori', "required|max:100|unique:product_categories,nama_kategori,$id"]]],
            'pelanggan' => [Customer::class, [
                'nama_toko' => ['Nama toko', 'required|max:100'], 'nama_pemilik' => ['Pemilik', 'nullable|max:100'],
                'no_hp' => ['No. HP', 'nullable|max:20'], 'alamat' => ['Alamat', 'nullable|max:200'],
                'plafon_kredit' => ['Plafon kredit', 'required|integer|min:0']]],
            'produk' => [Product::class, [
                'category_id' => ['Kategori', 'required|exists:product_categories,id'],
                'kode_sku' => ['SKU', "required|max:30|unique:products,kode_sku,$id"],
                'nama_produk' => ['Nama produk', 'required|max:100'], 'satuan' => ['Satuan dasar (ecer)', 'required|max:30'],
                'harga_pokok' => ['Harga pokok per satuan dasar', 'required|integer|min:0'],
                'harga_grosir' => ['Harga jual per satuan dasar', 'required|integer|min:0'],
                'stok_gudang' => ['Stok (satuan dasar)', 'required|integer|min:0'],
                'stok_minimum' => ['Stok minimum', 'required|integer|min:0'],
                'satuan_besar' => ['Satuan besar', 'nullable|max:30|required_with:isi_besar,harga_besar'],
                'isi_besar' => ['Isi satuan besar', 'nullable|integer|min:2|required_with:satuan_besar'],
                'harga_besar' => ['Harga satuan besar', 'nullable|integer|min:0|required_with:satuan_besar']]],
            'user' => [User::class, [
                'name' => ['Nama lengkap', 'required|max:100'],
                'username' => ['Username', "required|alpha_dash|unique:users,username,$id"],
                'email' => ['Email', "required|email|unique:users,email,$id"],
                'role' => ['Role (admin/kasir)', 'required|in:admin,kasir'],
                'password' => ['Password', ($id ? 'nullable' : 'required').'|min:8']]],
            default => abort(404),
        };
    }
    public function index(Request $r, string $type)
    {
        [$model, $fields] = $this->config($type);
        return view('master.index', ['type' => $type, 'fields' => $fields, 'rows' => $model::orderBy('id')->get(),
            'edit' => $r->query('edit') ? $model::findOrFail($r->query('edit')) : null, 'categories' => Category::all()]);
    }
    public function save(Request $r, string $type, ?int $id = null)
    {
        [$model, $fields] = $this->config($type, $id);
        $data = $r->validate(array_map(fn ($f) => $f[1], $fields));
        if ($type === 'user') {
            if (empty($data['password'])) unset($data['password']);
            if ($id === $r->user()->id && $data['role'] !== 'admin') return back()->with('warn', 'Anda tidak bisa menurunkan role sendiri.');
        }
        DB::transaction(function () use ($r, $type, $model, $id, $data) {
            $row = $id ? $model::lockForUpdate()->findOrFail($id) : new $model;
            $old = (int) $row->stok_gudang;
            $row->fill($data)->save();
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
        if ($type === 'user' && $id === $r->user()->id) return back()->with('warn', 'Tidak bisa menghapus akun sendiri.');
        try { $model::findOrFail($id)->delete(); }
        catch (QueryException) { return back()->with('warn', 'Data sudah dipakai, tidak bisa dihapus.'); }
        return back()->with('ok', 'Data dihapus.');
    }
}
