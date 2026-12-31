@extends('layouts.app')
@section('title', $p->nama.' - UMKMKU')
@section('meta_description', \Illuminate\Support\Str::limit($p->deskripsi, 150))
@section('og_type', 'product')

@section('content')
<section class="wrap detail">
    @if ($p->gambar_url)
        <div class="gambar gambar-foto">
            <img src="{{ $p->gambar_url }}" alt="{{ $p->nama }}">
        </div>
    @else
        <div class="gambar">{{ $p->ikon }}</div>
    @endif

    <div class="detail-info">
        <span class="badge-kecil">{{ $p->kategori }}</span>
        <h1>{{ $p->nama }}</h1>
        <p class="detail-toko">Toko: <strong>{{ $p->toko }}</strong> · Stok tersedia: <strong>{{ $p->stok }}</strong></p>
        <p class="harga">{{ $p->harga_format }}</p>
        <p class="detail-deskripsi">{{ $p->deskripsi }}</p>

        <form
            action="{{ route('pesanan.store', $p->id) }}"
            method="post"
            class="checkout-box"
            id="checkout-box"
            data-wa="{{ $waNumber }}"
            data-nama="{{ $p->nama }}"
            data-toko="{{ $p->toko }}"
            data-harga="{{ $p->harga }}"
        >
            @csrf

            <div class="form-row">
                <div class="form-group">
                    <label for="nama_pembeli">Nama Pembeli</label>
                    <input id="nama_pembeli" type="text" name="nama_pembeli" value="{{ old('nama_pembeli') }}" placeholder="Nama lengkap Anda" required>
                </div>
                <div class="form-group">
                    <label for="no_wa">No. WhatsApp</label>
                    <input id="no_wa" type="tel" name="no_wa" value="{{ old('no_wa') }}" placeholder="0812xxxxxxxx" required>
                </div>
            </div>

            <div class="form-group">
                <label for="alamat">Alamat Pengiriman / Lokasi COD</label>
                <textarea id="alamat" name="alamat" rows="2" placeholder="Jalan, RT/RW, patokan rumah..." required>{{ old('alamat') }}</textarea>
            </div>

            <div class="form-row">
                <div class="form-group">
                    <label for="jumlah-pesanan">Jumlah Pesanan</label>
                    <input
                        id="jumlah-pesanan"
                        type="number"
                        name="jumlah"
                        min="1"
                        max="{{ max(1, (int) $p->stok) }}"
                        value="{{ old('jumlah', 1) }}"
                        required
                    >
                </div>
                <div class="form-group">
                    <label for="catatan">Catatan (Opsional)</label>
                    <input id="catatan" type="text" name="catatan" value="{{ old('catatan') }}" placeholder="Misal: level pedas sedang">
                </div>
            </div>

            <div class="form-group">
                <label>Pilih Metode Pembayaran</label>
                <div class="pilihan-bayar">
                    @forelse ($metodePembayaran as $index => $metode)
                        <label class="opsi-bayar">
                            <input
                                type="radio"
                                name="metode_pembayaran"
                                value="{{ $metode->nama }}"
                                data-detail="{{ $metode->detail }}"
                                data-instruksi="{{ $metode->instruksi }}"
                                @checked(old('metode_pembayaran', $metodePembayaran->first()?->nama) === $metode->nama)
                            >
                            <span>
                                <strong>{{ $metode->ikon }} {{ $metode->nama }}</strong>
                                <small>{{ $metode->detail }}</small>
                            </span>
                        </label>
                    @empty
                        <p class="teks-red">Belum ada metode pembayaran aktif. Silakan konfirmasi via WhatsApp.</p>
                    @endforelse
                </div>
            </div>

            @if ($metodePembayaran->isNotEmpty())
                <div class="info-bayar-aktif" id="info-bayar-aktif">
                    <strong>Instruksi Pembayaran:</strong>
                    <span id="teks-instruksi">{{ $metodePembayaran->first()->instruksi }}</span>
                </div>
            @endif

            <div class="total-bar">
                <span>Estimasi Total</span>
                <strong id="estimasi-total">{{ $p->harga_format }}</strong>
            </div>

            <div class="detail-aksi">
                <button type="submit" class="tombol" @disabled($p->stok < 1)>
                    {{ $p->stok < 1 ? 'Stok Habis' : 'Buat Pesanan Sekarang' }}
                </button>
                <a class="tombol-outline" id="btn-pesan-wa" href="{{ $link }}" target="_blank" rel="noopener">
                    Tanya via WhatsApp
                </a>
            </div>
        </form>

        <p><a href="{{ route('home') }}#produk">← Kembali ke katalog produk</a></p>
    </div>
</section>

@if ($produkLain->isNotEmpty())
    <section class="wrap bagian">
        <h2>Produk Lainnya</h2>
        <div class="grid">
            @foreach ($produkLain as $item)
                <a class="kartu" href="{{ route('produk', $item->id) }}">
                    @if ($item->gambar_url)
                        <span class="gambar gambar-foto">
                            <img src="{{ $item->gambar_url }}" alt="{{ $item->nama }}" loading="lazy">
                        </span>
                    @else
                        <span class="gambar">{{ $item->ikon }}</span>
                    @endif
                    <span class="badge-kecil">{{ $item->kategori }}</span>
                    <strong>{{ $item->nama }}</strong>
                    <small>{{ $item->toko }}</small>
                    <b>{{ $item->harga_format }}</b>
                </a>
            @endforeach
        </div>
    </section>
@endif
@endsection
