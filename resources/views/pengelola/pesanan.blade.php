@extends('layouts.app')
@section('title', 'Pesanan Masuk - UMKMKU')

@section('content')
<section class="wrap bagian">
    <div class="dashboard-head">
        <div>
            <span class="badge-kecil">{{ $user->label_role }}</span>
            <h1>Pesanan Masuk</h1>
            <p class="subjudul">Pantau dan perbarui status pesanan dari pembeli secara real-time.</p>
        </div>
        <a class="tombol-outline" href="{{ route('pengelola.index') }}">← Kembali ke Dashboard</a>
    </div>

    <div class="panel">
        <div class="table-wrap">
            <table class="tabel">
                <thead>
                    <tr>
                        <th>Kode &amp; Waktu</th>
                        <th>Produk</th>
                        <th>Pembeli</th>
                        <th>Pembayaran</th>
                        <th>Total</th>
                        <th>Status</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($orders as $order)
                        <tr>
                            <td>
                                <strong>{{ $order->kode_pesanan }}</strong>
                                <small class="block-muted">{{ $order->created_at?->format('d M Y H:i') }}</small>
                            </td>
                            <td>
                                <strong>{{ $order->nama_produk }}</strong>
                                <small class="block-muted">{{ $order->nama_toko }} · {{ $order->jumlah }}x</small>
                            </td>
                            <td>
                                <strong>{{ $order->nama_pembeli }}</strong>
                                <small class="block-muted">{{ $order->no_wa }}</small>
                                <small class="block-muted">{{ \Illuminate\Support\Str::limit($order->alamat, 45) }}</small>
                            </td>
                            <td>{{ $order->metode_pembayaran }}</td>
                            <td><strong>{{ $order->total_format }}</strong></td>
                            <td>
                                <form action="{{ route('pengelola.pesanan.status', $order->id) }}" method="post" class="status-form">
                                    @csrf
                                    @method('PUT')
                                    <select name="status" aria-label="Status pesanan {{ $order->kode_pesanan }}">
                                        @foreach ($statusOptions as $value => $label)
                                            <option value="{{ $value }}" @selected($order->status === $value)>{{ $label }}</option>
                                        @endforeach
                                    </select>
                                    <button type="submit" class="btn-aksi">Simpan</button>
                                </form>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="tabel-kosong">
                                Belum ada pesanan masuk. Pesanan dari pembeli akan tampil di sini.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</section>
@endsection
