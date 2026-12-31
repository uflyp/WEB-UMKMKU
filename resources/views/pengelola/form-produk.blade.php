@extends('layouts.app')
@section('title', ($mode === 'edit' ? 'Edit Produk' : 'Tambah Produk').' - UMKMKU')

@section('content')
<section class="wrap bagian form-page">
    <div class="panel">
        <span class="badge-kecil">{{ $user->label_role }}</span>
        <h1>{{ $mode === 'edit' ? 'Edit Produk' : 'Tambah Produk Baru' }}</h1>
        <p class="subjudul">Unggah foto produk asli agar etalase lebih meyakinkan pembeli. Jika belum ada foto, ikon emoji akan ditampilkan.</p>

        <form
            action="{{ $mode === 'edit' ? route('pengelola.produk.update', $produk->id) : route('pengelola.produk.store') }}"
            method="post"
            enctype="multipart/form-data"
            class="form-stack"
        >
            @csrf
            @if ($mode === 'edit')
                @method('PUT')
            @endif

            <div class="form-row">
                <div class="form-group">
                    <label for="nama">Nama Produk</label>
                    <input id="nama" type="text" name="nama" value="{{ old('nama', $produk->nama) }}" required>
                </div>

                <div class="form-group">
                    <label for="ikon">Ikon / Emoji Cadangan</label>
                    <input id="ikon" type="text" name="ikon" value="{{ old('ikon', $produk->ikon) }}" maxlength="16" required>
                </div>
            </div>

            <div class="form-group">
                <label for="gambar">Foto Produk (Opsional, JPG/PNG/WEBP maks. 2 MB)</label>
                <input id="gambar" type="file" name="gambar" accept=".jpg,.jpeg,.png,.webp,image/jpeg,image/png,image/webp">
                @if ($produk->gambar_url)
                    <div class="preview-foto">
                        <img src="{{ $produk->gambar_url }}" alt="Foto {{ $produk->nama }}">
                        <label class="checkbox-label">
                            <input type="checkbox" name="hapus_gambar" value="1">
                            Hapus foto saat ini (kembali ke emoji)
                        </label>
                    </div>
                @endif
            </div>

            <div class="form-row">
                <div class="form-group">
                    <label for="kategori">Kategori</label>
                    <select id="kategori" name="kategori" required>
                        @foreach ($daftarKategori as $k)
                            <option value="{{ $k }}" @selected(old('kategori', $produk->kategori) === $k)>{{ $k }}</option>
                        @endforeach
                    </select>
                </div>

                <div class="form-group">
                    <label for="toko">Nama Toko</label>
                    <input
                        id="toko"
                        type="text"
                        name="toko"
                        value="{{ old('toko', $produk->toko) }}"
                        @readonly(! $user->isAdmin())
                        required
                    >
                </div>
            </div>

            <div class="form-row">
                <div class="form-group">
                    <label for="harga">Harga (Rp)</label>
                    <input id="harga" type="number" name="harga" min="500" step="500" value="{{ old('harga', $produk->harga) }}" required>
                </div>

                <div class="form-group">
                    <label for="stok">Stok</label>
                    <input id="stok" type="number" name="stok" min="0" value="{{ old('stok', $produk->stok) }}" required>
                </div>
            </div>

            <div class="form-group">
                <label for="deskripsi">Deskripsi Produk</label>
                <textarea id="deskripsi" name="deskripsi" rows="4" required>{{ old('deskripsi', $produk->deskripsi) }}</textarea>
            </div>

            <label class="checkbox-label">
                <input type="checkbox" name="is_featured" value="1" @checked(old('is_featured', $produk->is_featured))>
                Tandai sebagai produk unggulan (ditampilkan lebih atas di beranda)
            </label>

            <div class="form-actions">
                <button type="submit" class="tombol">
                    {{ $mode === 'edit' ? 'Simpan Perubahan' : 'Tambahkan Produk' }}
                </button>
                <a class="tombol-outline" href="{{ route('pengelola.index') }}">Batal</a>
            </div>
        </form>
    </div>
</section>
@endsection
