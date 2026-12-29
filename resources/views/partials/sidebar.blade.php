@php
    // [path, pola aktif, ikon, label]
    $menuUtama = [
        ['/dashboard', 'dashboard', '◈', 'Dashboard'],
        ['/faktur', 'faktur*', '▤', 'Faktur Penjualan'],
        ['/laporan', 'laporan', '▥', 'Laporan'],
    ];

    $menuAdmin = [
        ['/master/produk', 'master/produk*', '▣', 'Produk'],
        ['/master/kategori', 'master/kategori*', '▦', 'Kategori'],
        ['/master/pelanggan', 'master/pelanggan*', '♙', 'Pelanggan'],
        ['/master/user', 'master/user*', '♟', 'Pengguna'],
        ['/stok', 'stok', '↗', 'Mutasi Stok'],
    ];
@endphp

<aside class="sidebar">
    <a class="brand" href="/dashboard" style="text-decoration:none">
        <span class="brand-mark">漫</span>
        <span>BERKAH<small>GROSIR</small></span>
    </a>

    <div class="nav-label">MENU UTAMA / MAIN</div>
    <nav>
        @foreach ($menuUtama as [$url, $pola, $ikon, $label])
            <a class="nav-link {{ request()->is($pola) ? 'active' : '' }}" href="{{ $url }}">
                <span class="nav-icon">{{ $ikon }}</span>{{ $label }}
            </a>
        @endforeach

        @if (auth()->user()->isAdmin())
            <div class="nav-label">PENGELOLAAN / ADMIN</div>
            @foreach ($menuAdmin as [$url, $pola, $ikon, $label])
                <a class="nav-link {{ request()->is($pola) ? 'active' : '' }}" href="{{ $url }}">
                    <span class="nav-icon">{{ $ikon }}</span>{{ $label }}
                </a>
            @endforeach
        @endif
    </nav>

    <div class="sidebar-bottom">
        <div class="user-chip">LOGIN SEBAGAI<strong>{{ auth()->user()->name }}</strong></div>
        <form method="post" action="/logout">
            @csrf
            <button class="secondary" style="width:100%">↪ Keluar</button>
        </form>
    </div>
</aside>
