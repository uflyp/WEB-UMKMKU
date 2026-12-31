@extends('layouts.app')

@section('content')
<section class="hero">
    <div class="wrap">
        <span class="hero-badge">Platform Belanja UMKM Lokal</span>
        <h1>Belanja dari usaha kecil di sekitar kita</h1>
        <p>Camilan, kopi, hingga anyaman buatan tangan langsung dari pembuatnya. Pesanan tercatat rapi, pembayaran lengkap, dan terhubung langsung ke WhatsApp penjual.</p>

        <form class="cari" action="{{ route('home') }}#produk" method="get">
            <input
                type="search"
                name="q"
                value="{{ $q }}"
                placeholder="Cari produk atau nama toko..."
                aria-label="Cari produk atau toko"
            >
            <button type="submit">Cari</button>
        </form>

        <div class="hero-stats" aria-label="Ringkasan UMKMKU">
            <div><strong>{{ $statistik['produk'] }}+</strong><span>Produk Lokal</span></div>
            <div><strong>{{ $statistik['toko'] }}</strong><span>Toko UMKM</span></div>
            <div><strong>{{ $statistik['pembayaran'] }}</strong><span>Metode Bayar</span></div>
            <div><strong>0%</strong><span>Biaya Platform</span></div>
        </div>
    </div>
</section>

<section class="wrap keunggulan-strip" aria-label="Keunggulan UMKMKU">
    <div class="keunggulan-item">
        <span>✅</span>
        <div>
            <strong>Langsung dari Penjual</strong>
            <small>Harga jujur tanpa perantara</small>
        </div>
    </div>
    <div class="keunggulan-item">
        <span>🧾</span>
        <div>
            <strong>Pesanan Tercatat</strong>
            <small>Dapat kode pesanan otomatis</small>
        </div>
    </div>
    <div class="keunggulan-item">
        <span>💳</span>
        <div>
            <strong>Pembayaran Lengkap</strong>
            <small>Transfer Bank, QRIS, E-Wallet, COD</small>
        </div>
    </div>
    <div class="keunggulan-item">
        <span>💬</span>
        <div>
            <strong>Konfirmasi Cepat</strong>
            <small>Terhubung langsung ke WhatsApp</small>
        </div>
    </div>
</section>

<section id="produk" class="wrap bagian">
    <div class="section-head">
        <div>
            <h2>Produk UMKM Pilihan</h2>
            <p class="subjudul">Pilih produk favorit Anda dari pelaku usaha sekitar.</p>
        </div>
    </div>

    <div class="filter" role="navigation" aria-label="Filter kategori produk">
        <a href="{{ route('home', array_filter(['q' => $q])) }}#produk" @class(['aktif' => $kategori === ''])>Semua</a>
        @foreach ($daftarKategori as $k)
            <a
                href="{{ route('home', array_filter(['kategori' => $k, 'q' => $q])) }}#produk"
                @class(['aktif' => $kategori === $k])
            >
                {{ $k }}
            </a>
        @endforeach
    </div>

    <div class="grid">
        @forelse ($produk as $p)
            <a class="kartu" href="{{ route('produk', $p->id) }}">
                @if ($p->gambar_url)
                    <span class="gambar gambar-foto">
                        <img src="{{ $p->gambar_url }}" alt="{{ $p->nama }}" loading="lazy">
                    </span>
                @else
                    <span class="gambar">{{ $p->ikon }}</span>
                @endif
                <div class="kartu-meta">
                    <span class="badge-kecil">{{ $p->kategori }}</span>
                    @if ($p->is_featured)
                        <span class="badge-unggulan">Unggulan</span>
                    @endif
                </div>
                <strong>{{ $p->nama }}</strong>
                <small>{{ $p->toko }} · Stok {{ $p->stok }}</small>
                <b>{{ $p->harga_format }}</b>
            </a>
        @empty
            <div class="kosong">
                <p>Produk tidak ditemukan. Coba kata kunci lain atau pilih kategori <strong>Semua</strong>.</p>
            </div>
        @endforelse
    </div>
</section>

<section id="peran" class="wrap bagian">
    <div class="section-head">
        <div>
            <h2>Pembeli, Konsumen, Pemilik Toko &amp; Admin</h2>
            <p class="subjudul">Setiap peran di UMKMKU memiliki ruang dan kemudahan tersendiri.</p>
        </div>
    </div>

    <div class="peran-grid">
        @foreach ($daftarPeran as $peran)
            <article class="peran-kartu peran-{{ $peran['slug'] }}">
                <div class="peran-ikon" aria-hidden="true">{{ $peran['ikon'] }}</div>
                <h3>{{ $peran['judul'] }}</h3>
                <p>{{ $peran['deskripsi'] }}</p>
                <ul class="peran-poin">
                    @foreach ($peran['poin'] as $poin)
                        <li>{{ $poin }}</li>
                    @endforeach
                </ul>
                <a class="tombol-outline" href="{{ $peran['url_cta'] }}">{{ $peran['label_cta'] }}</a>
            </article>
        @endforeach
    </div>
</section>

<section id="pembayaran" class="wrap bagian">
    <div class="section-head">
        <div>
            <h2>Metode Pembayaran</h2>
            <p class="subjudul">Pilih cara bayar yang paling nyaman saat memesan produk.</p>
        </div>
    </div>

    <div class="bayar-grid">
        @forelse ($metodePembayaran as $metode)
            <div class="bayar-kartu">
                <div class="bayar-ikon" aria-hidden="true">{{ $metode->ikon }}</div>
                <div>
                    <span class="badge-kecil">{{ $metode->tipe }}</span>
                    <h3>{{ $metode->nama }}</h3>
                    <p class="bayar-detail">{{ $metode->detail }}</p>
                    <small>{{ $metode->instruksi }}</small>
                </div>
            </div>
        @empty
            <p>Metode pembayaran sedang diperbarui oleh pengelola.</p>
        @endforelse
    </div>
</section>

<section id="cara" class="wrap bagian">
    <h2>Cara Pesan</h2>
    <ol class="langkah">
        <li>
            <strong>Pilih produk &amp; jumlah</strong>
            <span>Cari produk berdasarkan nama, toko, atau kategori yang tersedia.</span>
        </li>
        <li>
            <strong>Isi data &amp; metode pembayaran</strong>
            <span>Pesanan langsung tercatat dengan kode unik dan instruksi pembayaran jelas.</span>
        </li>
        <li>
            <strong>Konfirmasi lewat WhatsApp</strong>
            <span>Kirim ringkasan pesanan otomatis ke penjual untuk pengiriman cepat.</span>
        </li>
    </ol>
</section>

<section class="wrap bagian">
    <h2>Kata Mereka tentang UMKMKU</h2>
    <div class="testi-grid">
        <blockquote class="testi-kartu">
            <p>“Belanja camilan buat acara keluarga jadi gampang banget. Pilih produk, bayar QRIS, langsung diantar.”</p>
            <footer>— Rina, Konsumen</footer>
        </blockquote>
        <blockquote class="testi-kartu">
            <p>“Sejak katalog toko saya masuk UMKMKU, pesanan rutin mingguan makin rapi dan stok gampang dipantau.”</p>
            <footer>— Bu Sari, Dapur Bu Sari</footer>
        </blockquote>
        <blockquote class="testi-kartu">
            <p>“Tidak ada potongan komisi, jadi margin usaha kecil kami tetap utuh dan pembeli tetap dapat harga terbaik.”</p>
            <footer>— Arif, Kopi Lereng</footer>
        </blockquote>
    </div>
</section>

<section class="wrap bagian">
    <div class="cta-banner">
        <div>
            <h2>Punya Usaha Lokal? Gabung ke UMKMKU Sekarang</h2>
            <p>Tampilkan produk Anda di katalog online tanpa biaya platform dan kelola pesanan lebih rapi.</p>
        </div>
        <a class="tombol" href="{{ $waDaftarToko }}" target="_blank" rel="noopener">Daftarkan Toko via WhatsApp</a>
    </div>
</section>
@endsection
