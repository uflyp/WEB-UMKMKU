<?php

namespace App\Support;

use Illuminate\Support\Collection;

/**
 * Penyimpanan data sementara berbasis session Laravel.
 * Memudahkan aplikasi langsung berjalan tanpa migrasi database.
 * Data dapat dipindahkan ke Eloquent/Database kapan saja.
 */
class UmkmStore
{
    public const WA_NUMBER = '6281234567890';

    private const PRODUK_KEY = 'umkm_produk';
    private const PEMBAYARAN_KEY = 'umkm_pembayaran';

    /**
     * Daftar produk awal.
     */
    public static function defaultProduk(): array
    {
        return [
            [
                'id' => 1,
                'nama' => 'Keripik Singkong Balado',
                'kategori' => 'Makanan',
                'harga' => 15000,
                'stok' => 40,
                'ikon' => '🍠',
                'toko' => 'Dapur Bu Sari',
                'deskripsi' => 'Keripik singkong renyah dengan bumbu balado pedas manis, kemasan 200 gram.',
            ],
            [
                'id' => 2,
                'nama' => 'Sambal Bawang Botol',
                'kategori' => 'Makanan',
                'harga' => 25000,
                'stok' => 25,
                'ikon' => '🌶️',
                'toko' => 'Sambal Nusantara',
                'deskripsi' => 'Sambal bawang rumahan tanpa bahan pengawet, kemasan botol 150 ml.',
            ],
            [
                'id' => 3,
                'nama' => 'Kopi Robusta Bubuk',
                'kategori' => 'Minuman',
                'harga' => 35000,
                'stok' => 18,
                'ikon' => '☕',
                'toko' => 'Kopi Lereng',
                'deskripsi' => 'Biji robusta pilihan yang disangrai dalam jumlah kecil, kemasan 250 gram.',
            ],
            [
                'id' => 4,
                'nama' => 'Jahe Merah Instan',
                'kategori' => 'Minuman',
                'harga' => 22000,
                'stok' => 30,
                'ikon' => '🫚',
                'toko' => 'Herbal Lestari',
                'deskripsi' => 'Minuman jahe merah hangat dan praktis, satu kotak berisi 10 saset.',
            ],
            [
                'id' => 5,
                'nama' => 'Tas Anyaman Pandan',
                'kategori' => 'Kerajinan',
                'harga' => 85000,
                'stok' => 12,
                'ikon' => '👜',
                'toko' => 'Anyam Karya',
                'deskripsi' => 'Tas belanja anyaman tangan dari daun pandan alami, kuat dan rapi.',
            ],
            [
                'id' => 6,
                'nama' => 'Batik Tulis Selendang',
                'kategori' => 'Fashion',
                'harga' => 120000,
                'stok' => 8,
                'ikon' => '🧣',
                'toko' => 'Batik Melati',
                'deskripsi' => 'Selendang batik tulis motif daun dengan pewarna kain yang lembut.',
            ],
        ];
    }

    /**
     * Daftar metode pembayaran awal.
     */
    public static function defaultPembayaran(): array
    {
        return [
            [
                'id' => 1,
                'nama' => 'Transfer Bank (BCA / BRI / Mandiri)',
                'tipe' => 'Transfer Bank',
                'ikon' => '🏦',
                'detail' => 'BCA 1234-5678-90 a.n. UMKMKU Store',
                'instruksi' => 'Transfer sesuai total pesanan, lalu kirim bukti transfer lewat WhatsApp.',
                'aktif' => true,
            ],
            [
                'id' => 2,
                'nama' => 'QRIS',
                'tipe' => 'QRIS',
                'ikon' => '📱',
                'detail' => 'Mendukung semua e-wallet & mobile banking',
                'instruksi' => 'Penjual akan mengirimkan kode QRIS resmi setelah pesanan dikonfirmasi.',
                'aktif' => true,
            ],
            [
                'id' => 3,
                'nama' => 'E-Wallet (DANA / OVO / GoPay)',
                'tipe' => 'E-Wallet',
                'ikon' => '💳',
                'detail' => '0812-3456-7890 a.n. UMKMKU Store',
                'instruksi' => 'Pilih aplikasi e-wallet favorit Anda dan sertakan nama produk di catatan.',
                'aktif' => true,
            ],
            [
                'id' => 4,
                'nama' => 'COD (Bayar di Tempat)',
                'tipe' => 'Tunai',
                'ikon' => '🤝',
                'detail' => 'Area sekitar toko (radius maks. 5 km)',
                'instruksi' => 'Siapkan uang pas saat kurir atau penjual mengantar pesanan ke alamat Anda.',
                'aktif' => true,
            ],
        ];
    }

    /**
     * Akun pengelola demo (dapat diatur ulang lewat file .env).
     */
    public static function akunPengelola(): array
    {
        return [
            [
                'username' => env('UMKM_ADMIN_USER', 'admin'),
                'password' => env('UMKM_ADMIN_PASSWORD', 'admin123'),
                'nama' => 'Admin UMKMKU',
                'role' => 'admin',
                'label_role' => 'Admin',
                'toko' => null,
            ],
            [
                'username' => env('UMKM_OWNER_USER', 'pemilik'),
                'password' => env('UMKM_OWNER_PASSWORD', 'pemilik123'),
                'nama' => 'Bu Sari (Pemilik Toko)',
                'role' => 'pemilik',
                'label_role' => 'Pemilik Toko',
                'toko' => 'Dapur Bu Sari',
            ],
        ];
    }

    /**
     * Data section peran pengguna di halaman utama.
     */
    public static function daftarPeran(): array
    {
        return [
            [
                'ikon' => '🛍️',
                'judul' => 'Pembeli',
                'slug' => 'pembeli',
                'deskripsi' => 'Cari produk UMKM sekitar, pilih jumlah serta metode pembayaran, lalu pesan langsung lewat WhatsApp.',
                'poin' => [
                    'Filter produk per kategori dan kata kunci',
                    'Pilih metode pembayaran sesuai kenyamanan',
                    'Pesan cepat dengan format chat otomatis',
                ],
                'label_cta' => 'Mulai Belanja',
                'url_cta' => '#produk',
            ],
            [
                'ikon' => '😊',
                'judul' => 'Konsumen',
                'slug' => 'konsumen',
                'deskripsi' => 'Nikmati produk lokal berkualitas langsung dari pembuatnya tanpa perantara yang panjang.',
                'poin' => [
                    'Informasi toko, stok, dan deskripsi jelas',
                    'Harga transparan langsung dari produsen',
                    'Dukung pertumbuhan ekonomi tetangga',
                ],
                'label_cta' => 'Lihat Produk',
                'url_cta' => '#produk',
            ],
            [
                'ikon' => '🏪',
                'judul' => 'Pemilik Toko',
                'slug' => 'pemilik',
                'deskripsi' => 'Masuk ke panel pengelola untuk memperbarui harga, stok, deskripsi, dan menambah produk toko sendiri.',
                'poin' => [
                    'Tambah dan edit produk milik toko Anda',
                    'Atur ketersediaan stok kapan saja',
                    'Terima pesanan langsung via WhatsApp',
                ],
                'label_cta' => 'Login Pemilik Toko',
                'url_cta' => route('login', ['role' => 'pemilik']),
            ],
            [
                'ikon' => '🛡️',
                'judul' => 'Admin',
                'slug' => 'admin',
                'deskripsi' => 'Kelola seluruh katalog UMKM, atur metode pembayaran yang aktif, dan pastikan informasi tetap rapi.',
                'poin' => [
                    'Akses penuh edit & hapus semua produk',
                    'Kelola daftar metode pembayaran toko',
                    'Reset data contoh kapan saja diperlukan',
                ],
                'label_cta' => 'Login Admin',
                'url_cta' => route('login', ['role' => 'admin']),
            ],
        ];
    }

    public static function allProduk(): Collection
    {
        if (! session()->has(self::PRODUK_KEY)) {
            session()->put(self::PRODUK_KEY, self::defaultProduk());
        }

        return collect(session(self::PRODUK_KEY))->values();
    }

    public static function saveProduk(Collection|array $items): void
    {
        $array = $items instanceof Collection ? $items->values()->all() : array_values($items);
        session()->put(self::PRODUK_KEY, $array);
    }

    public static function nextProdukId(): int
    {
        $max = self::allProduk()->max('id');

        return $max ? ((int) $max + 1) : 1;
    }

    public static function allPembayaran(): Collection
    {
        if (! session()->has(self::PEMBAYARAN_KEY)) {
            session()->put(self::PEMBAYARAN_KEY, self::defaultPembayaran());
        }

        return collect(session(self::PEMBAYARAN_KEY))->values();
    }

    public static function activePembayaran(): Collection
    {
        return self::allPembayaran()->where('aktif', true)->values();
    }

    public static function savePembayaran(Collection|array $items): void
    {
        $array = $items instanceof Collection ? $items->values()->all() : array_values($items);
        session()->put(self::PEMBAYARAN_KEY, $array);
    }

    public static function resetAll(): void
    {
        session()->put(self::PRODUK_KEY, self::defaultProduk());
        session()->put(self::PEMBAYARAN_KEY, self::defaultPembayaran());
    }
}
