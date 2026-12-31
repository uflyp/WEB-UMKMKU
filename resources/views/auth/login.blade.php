@extends('layouts.app')
@section('title', 'Login Pengelola - UMKMKU')

@section('content')
<section class="wrap auth-wrap">
    <div class="auth-card">
        <span class="badge-kecil">Area Pengelola</span>
        <h1>Login Pemilik Toko &amp; Admin</h1>
        <p class="subjudul">
            @if ($roleHint === 'admin')
                Masuk sebagai <strong>Admin</strong> untuk mengelola semua produk, pesanan, dan metode pembayaran.
            @elseif ($roleHint === 'pemilik')
                Masuk sebagai <strong>Pemilik Toko</strong> untuk mengelola produk dan pesanan toko Anda.
            @else
                Masuk untuk mengelola katalog produk, pesanan masuk, dan metode pembayaran.
            @endif
        </p>

        <form action="{{ route('login.post') }}" method="post" class="form-stack">
            @csrf

            <div class="form-group">
                <label for="username">Username</label>
                <input
                    id="username"
                    type="text"
                    name="username"
                    value="{{ old('username', app()->environment('local') ? ($roleHint === 'admin' ? 'admin' : ($roleHint === 'pemilik' ? 'pemilik' : '')) : '') }}"
                    placeholder="Masukkan username pengelola"
                    autocomplete="username"
                    required
                >
            </div>

            <div class="form-group">
                <label for="password">Password</label>
                <div class="password-wrap">
                    <input
                        id="password"
                        type="password"
                        name="password"
                        placeholder="Masukkan password"
                        autocomplete="current-password"
                        required
                    >
                    <button type="button" class="toggle-pass" data-target="password">Lihat</button>
                </div>
            </div>

            <label class="checkbox-label">
                <input type="checkbox" name="remember" value="1">
                Ingat saya di perangkat ini
            </label>

            <button type="submit" class="tombol tombol-full">Masuk ke Dashboard</button>
        </form>

        @if (app()->environment('local'))
            <div class="demo-akun">
                <p><strong>Mode Lokal — Akun Demo Awal:</strong></p>
                <ul>
                    <li><strong>Admin:</strong> username <code>admin</code> / password <code>admin123</code></li>
                    <li><strong>Pemilik Toko:</strong> username <code>pemilik</code> / password <code>pemilik123</code></li>
                </ul>
                <small>Catatan: Kotak ini otomatis disembunyikan saat <code>APP_ENV=production</code>.</small>
            </div>
        @endif

        <p class="auth-back">
            <a href="{{ route('home') }}">← Kembali ke halaman utama</a>
        </p>
    </div>
</section>
@endsection
