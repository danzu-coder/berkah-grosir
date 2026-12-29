@extends('layout')
@section('judul', 'Masuk — Berkah Grosir')

@section('isi')
    <div class="login-wrap">
        <section class="login-art">
            <div class="eyebrow" style="color:var(--yellow)">YOUR BUSINESS • YOUR STORY</div>
            <h1>JALANKAN BISNIS<span>SEPERTI HERO.</span></h1>
            <p>Kelola penjualan, stok, dan pelanggan dalam satu panel. Setiap transaksi adalah cerita baru.</p>
            <div class="pill" style="width:max-content;margin-top:12px">BERKAH GROSIR / EST. 2026</div>
        </section>

        <section class="login-panel">
            <form method="post" class="login-card">
                @csrf
                <div class="login-stamp">WELCOME BACK!</div>
                <div class="eyebrow">CHAPTER 00 / AUTHENTICATION</div>
                <h2 style="font-size:38px">Masuk ke Panel</h2>
                <p class="muted">Masukkan akun untuk melanjutkan pekerjaanmu.</p>

                <label>
                    Username
                    <input name="username" value="{{ old('username') }}" placeholder="Username kamu" required autofocus>
                </label>
                <label>
                    Password
                    <input type="password" name="password" placeholder="Password" required>
                </label>

                <button class="btn">Masuk Sekarang →</button>
            </form>
        </section>
    </div>
@endsection
