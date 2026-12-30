<!doctype html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width,initial-scale=1">
    <title>@yield('judul', 'Berkah Grosir — Manga Edition')</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Barlow+Condensed:wght@600;700;800;900&family=DM+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    @include('partials.styles')
    @include('partials.responsive')
</head>
<body>
    @auth
        <div class="app-shell">
            @include('partials.sidebar')
            <div class="menu-shade"></div>

            <div class="main-area">
                <header class="topbar">
                    <button type="button" class="menu-btn" aria-label="Buka menu" aria-expanded="false">☰</button>
                    <span class="topbar-kicker">Panel kontrol / Berkah Grosir</span>
                    <span class="topbar-tag">★ DAILY BUSINESS MODE</span>
                </header>

                <main>
                    @if (session('ok'))
                        <div class="ok">✓ {{ session('ok') }}</div>
                    @endif
                    @if (session('warn'))
                        <div class="warn">! {{ session('warn') }}</div>
                    @endif
                    @if ($errors->any())
                        <div class="warn err">
                            @foreach ($errors->all() as $e)
                                <div>• {{ $e }}</div>
                            @endforeach
                        </div>
                    @endif

                    @yield('isi')
                </main>
            </div>
        </div>
    @else
        @if (session('ok'))
            <div class="ok">{{ session('ok') }}</div>
        @endif
        @if ($errors->any())
            <div class="warn err">
                @foreach ($errors->all() as $e)
                    <div>{{ $e }}</div>
                @endforeach
            </div>
        @endif

        @yield('isi')
    @endauth
</body>
</html>
