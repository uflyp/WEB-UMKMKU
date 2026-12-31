<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('title', 'UMKMKU - Belanja Produk Lokal Pilihan Langsung dari Pelaku Usaha')</title>
    <meta name="description" content="@yield('meta_description', 'UMKMKU adalah katalog belanja produk lokal dari UMKM sekitar: makanan, minuman, kerajinan, dan fashion. Pesan cepat, pembayaran lengkap, langsung ke penjual.')">
    <meta name="robots" content="index, follow">
    <link rel="canonical" href="{{ url()->current() }}">
    <link rel="icon" href="data:image/svg+xml,<svg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 100 100'><text y='.9em' font-size='90'>🌿</text></svg>">

    <!-- Open Graph / Social Sharing -->
    <meta property="og:type" content="@yield('og_type', 'website')">
    <meta property="og:title" content="@yield('title', 'UMKMKU - Produk Lokal Pilihan')">
    <meta property="og:description" content="@yield('meta_description', 'Belanja camilan, kopi, kerajinan, dan fashion langsung dari usaha kecil di sekitar kita.')">
    <meta property="og:url" content="{{ url()->current() }}">
    <meta property="og:locale" content="id_ID">

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="{{ asset('css/umkm.css') }}">
</head>
<body>
    <header class="site-header">
        <div class="nav wrap">
            <a class="logo" href="{{ route('home') }}">🌿 UMKMKU</a>

            <nav class="nav-links" aria-label="Navigasi utama">
                <a href="{{ route('home') }}#produk">Produk</a>
                <a href="{{ route('home') }}#peran">Peran</a>
                <a href="{{ route('home') }}#pembayaran">Pembayaran</a>
                <a href="{{ route('home') }}#cara">Cara Pesan</a>

                @auth
                    <a class="nav-btn" href="{{ route('pengelola.index') }}">Dashboard</a>
                    <form action="{{ route('logout') }}" method="post" class="inline-form">
                        @csrf
                        <button type="submit" class="nav-logout">Keluar</button>
                    </form>
                @else
                    <a class="nav-btn" href="{{ route('login') }}">Login Pengelola</a>
                @endauth
            </nav>
        </div>
    </header>

    <main>
        @if (session('sukses'))
            <div class="wrap alert-wrap">
                <div class="alert alert-sukses" role="status">{{ session('sukses') }}</div>
            </div>
        @endif

        @if ($errors->any())
            <div class="wrap alert-wrap">
                <div class="alert alert-error" role="alert">
                    <ul>
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            </div>
        @endif

        @yield('content')
    </main>

    <footer class="site-footer">
        <div class="wrap footer-inner">
            <div>
                <p>© {{ date('Y') }} <strong>UMKMKU</strong>. Dukung usaha tetangga sendiri.</p>
                <small class="footer-note">Platform katalog &amp; pemesanan langsung UMKM lokal tanpa biaya potongan.</small>
            </div>
            <p class="footer-links">
                <a href="{{ route('home') }}#peran">Peran Pengguna</a>
                <a href="{{ route('home') }}#pembayaran">Metode Pembayaran</a>
                <a href="{{ route('sitemap') }}">Sitemap</a>
                <a href="{{ route('login') }}">Area Pengelola</a>
            </p>
        </div>
    </footer>

    <script src="{{ asset('js/umkm.js') }}" defer></script>
</body>
</html>
