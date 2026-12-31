@extends('layouts.app')
@section('title', 'Dashboard Pengelola - UMKMKU')

@section('content')
<section class="wrap bagian">
    <div class="dashboard-head">
        <div>
            <span class="badge-kecil">{{ $user->label_role }}</span>
            <h1>Dashboard Pengelola</h1>
            <p class="subjudul">
                Halo, <strong>{{ $user->name }}</strong>
                @if ($user->toko)
                    · Mengelola etalase <strong>{{ $user->toko }}</strong>
                @else
                    · Akses penuh semua toko, pesanan &amp; pembayaran
                @endif
            </p>
        </div>

        <div class="dashboard-actions">
            <a class="tombol" href="{{ route('pengelola.produk.create') }}">+ Tambah Produk</a>
            <a class="tombol-outline" href="{{ route('pengelola.pesanan') }}">
                Pesanan Masuk ({{ $pesananMenunggu }})
            </a>
            @if ($user->isAdmin())
                <a class="tombol-outline" href="{{ route('pengelola.pembayaran') }}">Kelola Pembayaran</a>
            @endif
        </div>
    </div>

    <div class="stat-grid">
        <div class="stat-card">
            <small>Total Produk Dikelola</small>
            <strong>{{ $totalProduk }}</strong>
        </div>
        <div class="stat-card">
            <small>Total Pesanan</small>
            <strong>{{ $totalPesanan }}</strong>
        </div>
        <div class="stat-card">
            <small>Menunggu Konfirmasi</small>
            <strong>{{ $pesananMenunggu }}</strong>
        </div>
        <div class="stat-card">
            <small>Metode Pembayaran Aktif</small>
            <strong>{{ $totalPembayaranAktif }}</strong>
        </div>
    </div>

    <div class="panel">
        <div class="panel-head">
            <h2>Daftar Produk</h2>
            <a href="{{ route('home') }}#produk" target="_blank" rel="noopener">Lihat Katalog Publik →</a>
        </div>

        <div class="table-wrap">
            <table class="tabel">
                <thead>
                    <tr>
                        <th>Produk</th>
                        <th>Toko</th>
                        <th>Kategori</th>
                        <th>Harga</th>
                        <th>Stok</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($produk as $p)
                        <tr>
                            <td>
                                <div class="tabel-produk">
                                    @if ($p->gambar_url)
                                        <img class="thumb-mini" src="{{ $p->gambar_url }}" alt="{{ $p->nama }}">
                                    @else
                                        <span class="ikon-mini">{{ $p->ikon }}</span>
                                    @endif
                                    <div>
                                        <strong>
                                            {{ $p->nama }}
                                            @if ($p->is_featured)
                                                <span class="badge-unggulan">Unggulan</span>
                                            @endif
                                        </strong>
                                        <small>{{ \Illuminate\Support\Str::limit($p->deskripsi, 55) }}</small>
                                    </div>
                                </div>
                            </td>
                            <td>{{ $p->toko }}</td>
                            <td><span class="badge-kecil">{{ $p->kategori }}</span></td>
                            <td><strong>{{ $p->harga_format }}</strong></td>
                            <td>{{ $p->stok }}</td>
                            <td>
                                <div class="aksi-grup">
                                    <a class="btn-aksi" href="{{ route('pengelola.produk.edit', $p->id) }}">Edit</a>
                                    <form
                                        action="{{ route('pengelola.produk.destroy', $p->id) }}"
                                        method="post"
                                        class="confirm-form"
                                        data-confirm="Hapus produk '{{ $p->nama }}'?"
                                    >
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="btn-aksi btn-hapus">Hapus</button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="tabel-kosong">
                                Belum ada produk. Klik <strong>+ Tambah Produk</strong> untuk mulai menambahkan.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</section>
@endsection
