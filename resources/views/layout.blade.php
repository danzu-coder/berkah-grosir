<!doctype html>
<html lang="id"><head><meta charset="utf-8"><meta name="viewport" content="width=device-width,initial-scale=1"><title>Berkah Grosir</title>
<style>
:root{--ink:#17261f;--green:#14603f;--rice:#f6f8f5;--gold:#e8b021;--line:#cdd8d0;--red:#a92d20}
*{box-sizing:border-box}body{margin:0;background:var(--rice);color:var(--ink);font:15px/1.5 "Segoe UI",system-ui,sans-serif}
nav{background:var(--green);border-bottom:5px solid var(--gold);padding:10px 16px;display:flex;flex-wrap:wrap;gap:14px;align-items:center}
nav a{color:#fff;text-decoration:none}nav form{margin-left:auto}main{max-width:1100px;margin:auto;padding:16px}
.grid{display:grid;grid-template-columns:repeat(auto-fit,minmax(190px,1fr));gap:12px;margin-bottom:16px}
.box{background:#fff;border:1px solid var(--line);border-radius:6px;padding:12px;margin-bottom:12px}.num{font-size:1.5rem;font-weight:700}
.scroll{overflow-x:auto}table{width:100%;border-collapse:collapse;background:#fff}th,td{padding:7px 9px;border-bottom:1px solid var(--line);text-align:left;white-space:nowrap}
input,select,button,.btn{font:inherit;padding:8px;border:1px solid var(--line);border-radius:5px;max-width:100%}
button,.btn{background:var(--green);color:#fff;cursor:pointer;text-decoration:none;display:inline-block}
label{display:block}label input,label select{width:100%}.ok,.warn{padding:10px;border-radius:5px;background:#dff0e4;margin-bottom:10px}.warn{background:#fdeccb}.err{background:#f8dcd8;color:var(--red)}
.bar{background:var(--gold);height:16px;border-radius:2px}
@media print{nav,.noprint,.ok,.warn{display:none!important}body{background:#fff}.page{break-after:page}.box{border:0}}
</style></head><body>
@auth<nav><strong style="color:#fff">Berkah Grosir</strong><a href="/dashboard">Dashboard</a><a href="/faktur">Faktur</a><a href="/laporan">Laporan</a>
@if(auth()->user()->isAdmin())<a href="/master/produk">Produk</a><a href="/master/kategori">Kategori</a><a href="/master/pelanggan">Pelanggan</a><a href="/master/user">User</a><a href="/stok">Mutasi stok</a>@endif
<form method="post" action="/logout">@csrf<button>Keluar ({{ auth()->user()->name }})</button></form></nav>@endauth
<main>
@if(session('ok'))<div class="ok">{{ session('ok') }}</div>@endif
@if(session('warn'))<div class="warn">{{ session('warn') }}</div>@endif
@if($errors->any())<div class="warn err">@foreach($errors->all() as $e)<div>{{ $e }}</div>@endforeach</div>@endif
@yield('isi')
</main></body></html>
