@extends('layouts.app')
@section('title', 'Kelola Metode Pembayaran - UMKMKU')

@section('content')
<section class="wrap bagian form-page">
    <div class="panel">
        <span class="badge-kecil">Khusus Admin</span>
        <h1>Kelola Metode Pembayaran</h1>
        <p class="subjudul">Perubahan disimpan permanen ke database dan langsung tampil di halaman publik.</p>

        <form action="{{ route('pengelola.pembayaran.update') }}" method="post" class="form-stack">
            @csrf
            @method('PUT')

            @foreach ($metodePembayaran as $i => $m)
                <fieldset class="bayar-fieldset">
                    <legend>{{ $m->ikon }} {{ $m->nama }}</legend>

                    <input type="hidden" name="metode[{{ $i }}][id]" value="{{ $m->id }}">

                    <div class="form-row">
                        <div class="form-group">
                            <label for="metode-nama-{{ $i }}">Nama Metode</label>
                            <input id="metode-nama-{{ $i }}" type="text" name="metode[{{ $i }}][nama]" value="{{ $m->nama }}" required>
                        </div>
                        <div class="form-group">
                            <label for="metode-tipe-{{ $i }}">Tipe</label>
                            <input id="metode-tipe-{{ $i }}" type="text" name="metode[{{ $i }}][tipe]" value="{{ $m->tipe }}" required>
                        </div>
                        <div class="form-group">
                            <label for="metode-ikon-{{ $i }}">Ikon</label>
                            <input id="metode-ikon-{{ $i }}" type="text" name="metode[{{ $i }}][ikon]" value="{{ $m->ikon }}" maxlength="16" required>
                        </div>
                    </div>

                    <div class="form-group">
                        <label for="metode-detail-{{ $i }}">Nomor Rekening / Info Utama</label>
                        <input id="metode-detail-{{ $i }}" type="text" name="metode[{{ $i }}][detail]" value="{{ $m->detail }}" required>
                    </div>

                    <div class="form-group">
                        <label for="metode-instruksi-{{ $i }}">Instruksi Pembeli</label>
                        <textarea id="metode-instruksi-{{ $i }}" name="metode[{{ $i }}][instruksi]" rows="2" required>{{ $m->instruksi }}</textarea>
                    </div>

                    <label class="checkbox-label">
                        <input type="checkbox" name="metode[{{ $i }}][aktif]" value="1" @checked($m->aktif)>
                        Tampilkan dan aktifkan metode pembayaran ini
                    </label>
                </fieldset>
            @endforeach

            <div class="form-actions">
                <button type="submit" class="tombol">Simpan Pengaturan</button>
                <a class="tombol-outline" href="{{ route('pengelola.index') }}">Kembali ke Dashboard</a>
            </div>
        </form>
    </div>
</section>
@endsection
