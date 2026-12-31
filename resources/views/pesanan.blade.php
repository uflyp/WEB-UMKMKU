@extends('layouts.app')
@section('title', 'Pesanan '.$order->kode_pesanan.' - UMKMKU')

@section('content')
<section class="wrap bagian form-page">
    <div class="panel">
        <span class="badge-kecil">Status: {{ $order->status_label }}</span>
        <h1>Pesanan Berhasil Dibuat!</h1>
        <p class="subjudul">Simpan kode pesanan Anda untuk memudahkan konfirmasi dengan penjual.</p>

        <div class="order-code-box">
            <small>Kode Pesanan</small>
            <strong>{{ $order->kode_pesanan }}</strong>
        </div>

        <div class="order-summary">
            <div><span>Produk</span><strong>{{ $order->nama_produk }} ({{ $order->jumlah }}x)</strong></div>
            <div><span>Toko</span><strong>{{ $order->nama_toko }}</strong></div>
            <div><span>Nama Pembeli</span><strong>{{ $order->nama_pembeli }}</strong></div>
            <div><span>No. WhatsApp</span><strong>{{ $order->no_wa }}</strong></div>
            <div><span>Alamat</span><strong>{{ $order->alamat }}</strong></div>
            <div><span>Metode Pembayaran</span><strong>{{ $order->metode_pembayaran }}</strong></div>
            @if ($order->catatan)
                <div><span>Catatan</span><strong>{{ $order->catatan }}</strong></div>
            @endif
            <div class="order-total"><span>Total Pembayaran</span><strong>{{ $order->total_format }}</strong></div>
        </div>

        @if ($metode)
            <div class="info-bayar-aktif" style="margin: 20px 0;">
                <strong>{{ $metode->ikon }} {{ $metode->detail }}</strong><br>
                <span>{{ $metode->instruksi }}</span>
            </div>
        @endif

        <div class="detail-aksi">
            <a class="tombol" href="{{ $waLink }}" target="_blank" rel="noopener">Konfirmasi Pembayaran via WhatsApp</a>
            <a class="tombol-outline" href="{{ route('home') }}#produk">Belanja Lagi</a>
        </div>
    </div>
</section>
@endsection
