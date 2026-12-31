<?php

namespace Database\Seeders;

use App\Models\PaymentMethod;
use App\Models\Product;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        $admin = User::updateOrCreate(
            ['username' => env('UMKM_ADMIN_USER', 'admin')],
            [
                'name' => 'Admin UMKMKU',
                'email' => 'admin@umkmku.local',
                'password' => Hash::make(env('UMKM_ADMIN_PASSWORD', 'admin123')),
                'role' => 'admin',
                'toko' => null,
            ]
        );

        $pemilik = User::updateOrCreate(
            ['username' => env('UMKM_OWNER_USER', 'pemilik')],
            [
                'name' => 'Bu Sari (Pemilik Toko)',
                'email' => 'pemilik@umkmku.local',
                'password' => Hash::make(env('UMKM_OWNER_PASSWORD', 'pemilik123')),
                'role' => 'pemilik',
                'toko' => 'Dapur Bu Sari',
            ]
        );

        $produkAwal = [
            [
                'nama' => 'Keripik Singkong Balado',
                'kategori' => 'Makanan',
                'harga' => 15000,
                'stok' => 40,
                'ikon' => '🍠',
                'toko' => 'Dapur Bu Sari',
                'user_id' => $pemilik->id,
                'deskripsi' => 'Keripik singkong renyah dengan bumbu balado pedas manis, kemasan 200 gram. Dibuat setiap hari tanpa bahan pengawet.',
                'is_featured' => true,
            ],
            [
                'nama' => 'Sambal Bawang Botol',
                'kategori' => 'Makanan',
                'harga' => 25000,
                'stok' => 25,
                'ikon' => '🌶️',
                'toko' => 'Sambal Nusantara',
                'user_id' => $admin->id,
                'deskripsi' => 'Sambal bawang rumahan tanpa pengawet, kemasan botol kaca 150 ml. Pedas gurih cocok untuk lauk harian.',
                'is_featured' => true,
            ],
            [
                'nama' => 'Kopi Robusta Bubuk',
                'kategori' => 'Minuman',
                'harga' => 35000,
                'stok' => 18,
                'ikon' => '☕',
                'toko' => 'Kopi Lereng',
                'user_id' => $admin->id,
                'deskripsi' => 'Biji robusta pilihan yang disangrai dalam jumlah kecil, aroma kuat dan nikmat. Kemasan 250 gram.',
                'is_featured' => true,
            ],
            [
                'nama' => 'Jahe Merah Instan',
                'kategori' => 'Minuman',
                'harga' => 22000,
                'stok' => 30,
                'ikon' => '🫚',
                'toko' => 'Herbal Lestari',
                'user_id' => $admin->id,
                'deskripsi' => 'Minuman jahe merah hangat dan praktis dengan gula aren asli, satu kotak berisi 10 saset.',
                'is_featured' => false,
            ],
            [
                'nama' => 'Tas Anyaman Pandan',
                'kategori' => 'Kerajinan',
                'harga' => 85000,
                'stok' => 12,
                'ikon' => '👜',
                'toko' => 'Anyam Karya',
                'user_id' => $admin->id,
                'deskripsi' => 'Tas belanja anyaman tangan dari daun pandan alami, kuat, rapi, dan ramah lingkungan.',
                'is_featured' => false,
            ],
            [
                'nama' => 'Batik Tulis Selendang',
                'kategori' => 'Fashion',
                'harga' => 120000,
                'stok' => 8,
                'ikon' => '🧣',
                'toko' => 'Batik Melati',
                'user_id' => $admin->id,
                'deskripsi' => 'Selendang batik tulis motif daun dengan pewarna kain lembut, nyaman dipakai untuk acara resmi maupun santai.',
                'is_featured' => true,
            ],
        ];

        foreach ($produkAwal as $item) {
            $slug = Str::slug($item['nama']);
            Product::updateOrCreate(['slug' => $slug], array_merge($item, ['slug' => $slug]));
        }

        $pembayaranAwal = [
            [
                'nama' => 'Transfer Bank (BCA / BRI / Mandiri)',
                'tipe' => 'Transfer Bank',
                'ikon' => '🏦',
                'detail' => 'BCA 1234-5678-90 a.n. UMKMKU Store',
                'instruksi' => 'Transfer sesuai total pesanan, lalu kirim bukti transfer lewat WhatsApp.',
                'aktif' => true,
                'urutan' => 1,
            ],
            [
                'nama' => 'QRIS',
                'tipe' => 'QRIS',
                'ikon' => '📱',
                'detail' => 'Mendukung semua e-wallet & mobile banking',
                'instruksi' => 'Penjual akan mengirimkan kode QRIS resmi setelah pesanan dikonfirmasi.',
                'aktif' => true,
                'urutan' => 2,
            ],
            [
                'nama' => 'E-Wallet (DANA / OVO / GoPay)',
                'tipe' => 'E-Wallet',
                'ikon' => '💳',
                'detail' => '0812-3456-7890 a.n. UMKMKU Store',
                'instruksi' => 'Pilih aplikasi e-wallet favorit Anda dan sertakan kode pesanan di catatan.',
                'aktif' => true,
                'urutan' => 3,
            ],
            [
                'nama' => 'COD (Bayar di Tempat)',
                'tipe' => 'Tunai',
                'ikon' => '🤝',
                'detail' => 'Area sekitar toko (radius maks. 5 km)',
                'instruksi' => 'Siapkan uang pas saat kurir atau penjual mengantar pesanan ke alamat Anda.',
                'aktif' => true,
                'urutan' => 4,
            ],
        ];

        foreach ($pembayaranAwal as $m) {
            PaymentMethod::updateOrCreate(['nama' => $m['nama']], $m);
        }
    }
}
