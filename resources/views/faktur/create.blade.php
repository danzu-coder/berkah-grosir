@extends('layout') @section('isi')
<h2>Faktur baru</h2><p>Nomor faktur dibuat otomatis saat disimpan.</p>
<form method="post" action="/faktur">@csrf
<div class="box grid">
<label>Pelanggan<select name="customer_id"><option value="">Pembeli Umum (tunai)</option>@foreach($customers as $c)<option value="{{ $c->id }}" @selected(old('customer_id')==$c->id)>{{ $c->nama_toko }}</option>@endforeach</select></label>
<label>Jenis<select name="jenis_transaksi" id="jenis"><option value="tunai">Tunai (COD)</option><option value="tempo" @selected(old('jenis_transaksi')=='tempo')>Kredit / Tempo</option></select></label>
<label>Jatuh tempo<input type="date" name="tanggal_jatuh_tempo" value="{{ old('tanggal_jatuh_tempo', today()->addDays(14)->toDateString()) }}"></label>
<label>Metode bayar<select name="metode"><option value="tunai">Tunai</option><option value="transfer">Transfer</option></select></label>
</div>
<div id="items"></div><p><button type="button" id="add">Tambah barang</button></p>
<div class="box grid">
<label>Diskon partai (Rp)<input type="number" min="0" name="diskon" id="diskon" value="{{ old('diskon',0) }}"></label>
<label>DP (khusus tempo)<input type="number" min="0" name="dibayar" value="{{ old('dibayar',0) }}"></label>
<div>Grand total<div class="num" id="total">Rp 0</div></div></div>
<button>Simpan faktur</button></form>
<script>
const P=@json($products->keyBy('id')), box=document.querySelector('#items'); let n=0;
const rp=v=>'Rp '+v.toLocaleString('id-ID');
function hitung(){let t=0;box.querySelectorAll('.row').forEach(r=>{const p=P[r.querySelector('.p').value],big=r.querySelector('.u').value==='besar',h=Number(big?p.harga_besar:p.harga_grosir),s=h*(r.querySelector('.q').value||0);r.querySelector('.s').textContent=rp(h)+' × qty = '+rp(s);t+=s});document.querySelector('#total').textContent=rp(Math.max(0,t-document.querySelector('#diskon').value))}
function tambah(v={}){const r=document.createElement('div'),i=n++;r.className='row box grid';
r.innerHTML=`<label>Komoditas<select class="p" name="items[${i}][product_id]"></select></label><label>Satuan<select class="u" name="items[${i}][unit]"></select></label><label>Qty<input class="q" type="number" min="1" name="items[${i}][qty]" required></label><div><div class="s"></div><button type="button">Hapus</button></div>`;
const p=r.querySelector('.p'),u=r.querySelector('.u');Object.values(P).forEach(x=>p.add(new Option(`${x.nama_produk} (stok ${x.stok_gudang} ${x.satuan})`,x.id)));
const units=()=>{const x=P[p.value];u.length=0;u.add(new Option(x.satuan,'dasar'));if(x.satuan_besar)u.add(new Option(`${x.satuan_besar} (isi ${x.isi_besar})`,'besar'))};
if(v.product_id)p.value=v.product_id;units();u.value=v.unit||'dasar';r.querySelector('.q').value=v.qty||1;p.onchange=()=>{units();hitung()};r.querySelector('button').onclick=()=>{r.remove();hitung()};box.append(r);hitung()}
document.querySelector('#add').onclick=()=>Object.keys(P).length&&tambah();document.querySelector('form[action="/faktur"]').oninput=hitung;
const old=Object.values({{ Illuminate\Support\Js::from(old('items', [])) }});old.length?old.forEach(tambah):Object.keys(P).length&&tambah();
</script>
@endsection
