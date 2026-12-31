<?php

namespace App\Http\Controllers;

use App\Models\Order;
use App\Models\PaymentMethod;
use App\Models\Product;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use Illuminate\View\View;

class UmkmController extends Controller
{
    public static function waNumber(): string
    {
        return (string) env('UMKM_WA_NUMBER', '6281234567890');
    }

    public function index(Request $request): View
    {
        $q = trim((string) $request->query('q', ''));
        $kategori = trim((string) $request->query('kategori', ''));

        $produk = Product::query()
            ->when($q !== '', function ($query) use ($q) {
                $like = "%{$q}%";
                $query->where(function ($sub) use ($like) {
                    $sub->where('nama', 'like', $like)
                        ->orWhere('toko', 'like', $like)
                        ->orWhere('deskripsi', 'like', $like);
                });
            })
            ->when($kategori !== '', fn ($query) => $query->where('kategori', $kategori))
            ->orderByDesc('is_featured')
            ->orderByDesc('id')
            ->get();

        $daftarKategori = Product::query()
            ->select('kategori')
            ->distinct()
            ->orderBy('kategori')
            ->pluck('kategori');

        $daftarPeran = [
            [
                'ikon' => '🛍️',
                'judul' => 'Pembeli',
                'slug' => 'pembeli',
                'deskripsi' => 'Cari produk UMKM sekitar, pilih jumlah serta metode pembayaran, lalu buat pesanan tercatat dengan mudah.',
                'poin' => [
                    'Filter produk per kategori dan kata kunci',
                    'Pilih metode pembayaran sesuai kenyamanan',
                    'Dapat kode pesanan & konfirmasi WhatsApp',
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
                    'Foto, stok, dan deskripsi produk transparan',
                    'Harga langsung dari pelaku usaha sekitar',
                    'Dukung pertumbuhan ekonomi komunitas',
                ],
                'label_cta' => 'Lihat Produk',
                'url_cta' => '#produk',
            ],
            [
                'ikon' => '🏪',
                'judul' => 'Pemilik Toko',
                'slug' => 'pemilik',
                'deskripsi' => 'Masuk ke panel pengelola untuk mengunggah foto produk, mengatur harga/stok, dan memproses pesanan masuk.',
                'poin' => [
                    'Tambah, edit, & unggah foto produk sendiri',
                    'Pantau dan ubah status pesanan masuk',
                    'Terima konfirmasi pembeli via WhatsApp',
                ],
                'label_cta' => 'Login Pemilik Toko',
                'url_cta' => route('login', ['role' => 'pemilik']),
            ],
            [
                'ikon' => '🛡️',
                'judul' => 'Admin',
                'slug' => 'admin',
                'deskripsi' => 'Kelola seluruh katalog UMKM, atur metode pembayaran yang aktif, dan pantau semua transaksi toko.',
                'poin' => [
                    'Akses penuh edit & hapus semua produk',
                    'Kelola metode pembayaran di database',
                    'Monitor seluruh pesanan dari semua toko',
                ],
                'label_cta' => 'Login Admin',
                'url_cta' => route('login', ['role' => 'admin']),
            ],
        ];

        $metodePembayaran = PaymentMethod::aktif()->get();

        $statistik = [
            'produk' => Product::count(),
            'toko' => Product::query()->select('toko')->distinct()->count(),
            'pembayaran' => $metodePembayaran->count(),
            'pesanan' => Order::count(),
        ];

        $waDaftarToko = 'https://wa.me/'.self::waNumber().'?text='.rawurlencode('Halo Admin UMKMKU, saya pemilik usaha lokal dan ingin mendaftarkan toko saya di UMKMKU.');

        return view('home', [
            'produk' => $produk,
            'daftarKategori' => $daftarKategori,
            'daftarPeran' => $daftarPeran,
            'metodePembayaran' => $metodePembayaran,
            'statistik' => $statistik,
            'waDaftarToko' => $waDaftarToko,
            'q' => $q,
            'kategori' => $kategori,
        ]);
    }

    public function show(int $id): View
    {
        $p = Product::findOrFail($id);
        $metodePembayaran = PaymentMethod::aktif()->get();
        $defaultMetode = $metodePembayaran->first();
        $namaMetode = $defaultMetode?->nama ?? 'Konfirmasi via WhatsApp';

        $pesan = rawurlencode(
            "Halo {$p->toko}, saya mau pesan:\n"
            ."- Produk: {$p->nama}\n"
            ."- Jumlah: 1\n"
            ."- Estimasi Total: {$p->harga_format}\n"
            ."- Metode Pembayaran: {$namaMetode}"
        );

        $produkLain = Product::query()
            ->where('id', '!=', $p->id)
            ->orderByDesc('is_featured')
            ->limit(3)
            ->get();

        return view('produk', [
            'p' => $p,
            'waNumber' => self::waNumber(),
            'metodePembayaran' => $metodePembayaran,
            'produkLain' => $produkLain,
            'link' => 'https://wa.me/'.self::waNumber()."?text={$pesan}",
        ]);
    }

    public function storeOrder(Request $request, int $id): RedirectResponse
    {
        $product = Product::findOrFail($id);

        $data = $request->validate([
            'nama_pembeli' => ['required', 'string', 'max:100'],
            'no_wa' => ['required', 'string', 'max:30'],
            'alamat' => ['required', 'string', 'max:400'],
            'jumlah' => ['required', 'integer', 'min:1', 'max:'.max(1, $product->stok)],
            'metode_pembayaran' => ['required', 'string', 'max:120'],
            'catatan' => ['nullable', 'string', 'max:300'],
        ], [
            'nama_pembeli.required' => 'Nama pembeli wajib diisi.',
            'no_wa.required' => 'Nomor WhatsApp wajib diisi.',
            'alamat.required' => 'Alamat pengiriman / catatan lokasi wajib diisi.',
            'jumlah.max' => 'Jumlah melebihi stok yang tersedia.',
            'metode_pembayaran.required' => 'Silakan pilih metode pembayaran.',
        ]);

        if ($product->stok < $data['jumlah']) {
            return back()
                ->withInput()
                ->withErrors(['jumlah' => 'Maaf, stok produk saat ini tidak mencukupi.']);
        }

        $order = DB::transaction(function () use ($product, $data) {
            $kode = 'UMKM-'.now()->format('ymd').'-'.strtoupper(Str::random(4));
            $total = $product->harga * (int) $data['jumlah'];

            $order = Order::create([
                'kode_pesanan' => $kode,
                'product_id' => $product->id,
                'nama_produk' => $product->nama,
                'nama_toko' => $product->toko,
                'nama_pembeli' => trim($data['nama_pembeli']),
                'no_wa' => trim($data['no_wa']),
                'alamat' => trim($data['alamat']),
                'jumlah' => (int) $data['jumlah'],
                'harga_satuan' => $product->harga,
                'total' => $total,
                'metode_pembayaran' => trim($data['metode_pembayaran']),
                'catatan' => $data['catatan'] ? trim($data['catatan']) : null,
                'status' => 'menunggu',
            ]);

            $product->decrement('stok', (int) $data['jumlah']);

            return $order;
        });

        return redirect()
            ->route('pesanan.show', $order->kode_pesanan)
            ->with('sukses', "Pesanan {$order->kode_pesanan} berhasil dibuat! Silakan konfirmasi via WhatsApp.");
    }

    public function showOrder(string $kode): View
    {
        $order = Order::where('kode_pesanan', $kode)->firstOrFail();
        $metode = PaymentMethod::where('nama', $order->metode_pembayaran)->first();

        $pesan = rawurlencode(
            "Halo {$order->nama_toko}, saya sudah membuat pesanan di UMKMKU:\n"
            ."- Kode Pesanan: {$order->kode_pesanan}\n"
            ."- Produk: {$order->nama_produk} ({$order->jumlah}x)\n"
            ."- Total: {$order->total_format}\n"
            ."- Pembayaran: {$order->metode_pembayaran}\n"
            ."- Nama: {$order->nama_pembeli}\n"
            ."- Alamat: {$order->alamat}"
        );

        return view('pesanan', [
            'order' => $order,
            'metode' => $metode,
            'waLink' => 'https://wa.me/'.self::waNumber()."?text={$pesan}",
        ]);
    }

    public function sitemap(): Response
    {
        $products = Product::query()->select('id', 'updated_at')->orderBy('id')->get();
        $urls = [
            ['loc' => route('home'), 'lastmod' => now()->toAtomString()],
        ];

        foreach ($products as $product) {
            $urls[] = [
                'loc' => route('produk', $product->id),
                'lastmod' => ($product->updated_at ?? now())->toAtomString(),
            ];
        }

        $xml = view('sitemap', ['urls' => $urls])->render();

        return response($xml, 200)->header('Content-Type', 'application/xml');
    }
}
