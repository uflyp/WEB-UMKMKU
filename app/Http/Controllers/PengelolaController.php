<?php

namespace App\Http\Controllers;

use App\Models\Order;
use App\Models\PaymentMethod;
use App\Models\Product;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Illuminate\View\View;

class PengelolaController extends Controller
{
    private function currentUser(): ?User
    {
        return Auth::user();
    }

    private function guardLogin(): ?RedirectResponse
    {
        if (! Auth::check()) {
            return redirect()
                ->route('login')
                ->withErrors(['username' => 'Silakan login sebagai pengelola terlebih dahulu.']);
        }

        return null;
    }

    private function canManageProduk(User $user, Product $product): bool
    {
        if ($user->isAdmin()) {
            return true;
        }

        return $user->toko !== null && $product->toko === $user->toko;
    }

    private function canManageOrder(User $user, Order $order): bool
    {
        if ($user->isAdmin()) {
            return true;
        }

        return $user->toko !== null && $order->nama_toko === $user->toko;
    }

    public function index(): View|RedirectResponse
    {
        if ($redirect = $this->guardLogin()) {
            return $redirect;
        }

        $user = $this->currentUser();
        $produkQuery = Product::query()->orderByDesc('id');
        $orderQuery = Order::query();

        if (! $user->isAdmin()) {
            $produkQuery->where('toko', $user->toko);
            $orderQuery->where('nama_toko', $user->toko);
        }

        $produk = $produkQuery->get();

        return view('pengelola.dashboard', [
            'user' => $user,
            'produk' => $produk,
            'totalProduk' => $produk->count(),
            'totalKategori' => $produk->pluck('kategori')->unique()->count(),
            'totalPesanan' => $orderQuery->count(),
            'pesananMenunggu' => (clone $orderQuery)->where('status', 'menunggu')->count(),
            'totalPembayaranAktif' => PaymentMethod::aktif()->count(),
        ]);
    }

    public function create(): View|RedirectResponse
    {
        if ($redirect = $this->guardLogin()) {
            return $redirect;
        }

        $user = $this->currentUser();

        return view('pengelola.form-produk', [
            'user' => $user,
            'mode' => 'tambah',
            'produk' => new Product([
                'kategori' => 'Makanan',
                'harga' => 15000,
                'stok' => 10,
                'ikon' => '📦',
                'toko' => $user->toko ?? '',
                'is_featured' => false,
            ]),
            'daftarKategori' => ['Makanan', 'Minuman', 'Kerajinan', 'Fashion', 'Lainnya'],
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        if ($redirect = $this->guardLogin()) {
            return $redirect;
        }

        $user = $this->currentUser();
        $data = $this->validateProduk($request);

        if (! $user->isAdmin()) {
            $data['toko'] = $user->toko;
        }

        $gambarPath = null;
        if ($request->hasFile('gambar')) {
            $gambarPath = $request->file('gambar')->store('products', 'public');
        }

        Product::create([
            'user_id' => $user->id,
            'nama' => $data['nama'],
            'slug' => $this->uniqueSlug($data['nama']),
            'kategori' => $data['kategori'],
            'harga' => (int) $data['harga'],
            'stok' => (int) $data['stok'],
            'ikon' => $data['ikon'],
            'gambar' => $gambarPath,
            'toko' => $data['toko'],
            'deskripsi' => $data['deskripsi'],
            'is_featured' => $request->boolean('is_featured'),
        ]);

        return redirect()
            ->route('pengelola.index')
            ->with('sukses', "Produk \"{$data['nama']}\" berhasil ditambahkan.");
    }

    public function edit(int $id): View|RedirectResponse
    {
        if ($redirect = $this->guardLogin()) {
            return $redirect;
        }

        $user = $this->currentUser();
        $produk = Product::findOrFail($id);
        abort_if(! $this->canManageProduk($user, $produk), 403, 'Anda tidak memiliki akses ke produk toko lain.');

        return view('pengelola.form-produk', [
            'user' => $user,
            'mode' => 'edit',
            'produk' => $produk,
            'daftarKategori' => ['Makanan', 'Minuman', 'Kerajinan', 'Fashion', 'Lainnya'],
        ]);
    }

    public function update(Request $request, int $id): RedirectResponse
    {
        if ($redirect = $this->guardLogin()) {
            return $redirect;
        }

        $user = $this->currentUser();
        $produk = Product::findOrFail($id);
        abort_if(! $this->canManageProduk($user, $produk), 403, 'Anda tidak memiliki akses ke produk toko lain.');

        $data = $this->validateProduk($request);

        if (! $user->isAdmin()) {
            $data['toko'] = $user->toko;
        }

        $gambarPath = $produk->gambar;
        if ($request->boolean('hapus_gambar') && $gambarPath) {
            Storage::disk('public')->delete($gambarPath);
            $gambarPath = null;
        }

        if ($request->hasFile('gambar')) {
            if ($gambarPath) {
                Storage::disk('public')->delete($gambarPath);
            }
            $gambarPath = $request->file('gambar')->store('products', 'public');
        }

        $produk->update([
            'nama' => $data['nama'],
            'slug' => $produk->nama === $data['nama'] ? $produk->slug : $this->uniqueSlug($data['nama'], $produk->id),
            'kategori' => $data['kategori'],
            'harga' => (int) $data['harga'],
            'stok' => (int) $data['stok'],
            'ikon' => $data['ikon'],
            'gambar' => $gambarPath,
            'toko' => $data['toko'],
            'deskripsi' => $data['deskripsi'],
            'is_featured' => $request->boolean('is_featured'),
        ]);

        return redirect()
            ->route('pengelola.index')
            ->with('sukses', "Produk \"{$data['nama']}\" berhasil diperbarui.");
    }

    public function destroy(int $id): RedirectResponse
    {
        if ($redirect = $this->guardLogin()) {
            return $redirect;
        }

        $user = $this->currentUser();
        $produk = Product::findOrFail($id);
        abort_if(! $this->canManageProduk($user, $produk), 403, 'Anda tidak memiliki akses ke produk toko lain.');

        if ($produk->gambar) {
            Storage::disk('public')->delete($produk->gambar);
        }

        $nama = $produk->nama;
        $produk->delete();

        return redirect()
            ->route('pengelola.index')
            ->with('sukses', "Produk \"{$nama}\" berhasil dihapus.");
    }

    public function orders(): View|RedirectResponse
    {
        if ($redirect = $this->guardLogin()) {
            return $redirect;
        }

        $user = $this->currentUser();
        $query = Order::query()->latest();

        if (! $user->isAdmin()) {
            $query->where('nama_toko', $user->toko);
        }

        return view('pengelola.pesanan', [
            'user' => $user,
            'orders' => $query->get(),
            'statusOptions' => Order::STATUS_OPTIONS,
        ]);
    }

    public function updateOrderStatus(Request $request, int $id): RedirectResponse
    {
        if ($redirect = $this->guardLogin()) {
            return $redirect;
        }

        $user = $this->currentUser();
        $order = Order::findOrFail($id);
        abort_if(! $this->canManageOrder($user, $order), 403, 'Anda tidak memiliki akses ke pesanan toko lain.');

        $data = $request->validate([
            'status' => ['required', 'in:'.implode(',', array_keys(Order::STATUS_OPTIONS))],
        ]);

        $order->update(['status' => $data['status']]);

        return redirect()
            ->route('pengelola.pesanan')
            ->with('sukses', "Status pesanan {$order->kode_pesanan} diubah menjadi {$order->status_label}.");
    }

    public function editPembayaran(): View|RedirectResponse
    {
        if ($redirect = $this->guardLogin()) {
            return $redirect;
        }

        $user = $this->currentUser();
        abort_if(! $user->isAdmin(), 403, 'Hanya Admin yang dapat mengelola metode pembayaran.');

        return view('pengelola.pembayaran', [
            'user' => $user,
            'metodePembayaran' => PaymentMethod::query()->orderBy('urutan')->orderBy('id')->get(),
        ]);
    }

    public function updatePembayaran(Request $request): RedirectResponse
    {
        if ($redirect = $this->guardLogin()) {
            return $redirect;
        }

        $user = $this->currentUser();
        abort_if(! $user->isAdmin(), 403, 'Hanya Admin yang dapat mengelola metode pembayaran.');

        $validated = $request->validate([
            'metode' => ['required', 'array', 'min:1'],
            'metode.*.id' => ['required', 'integer', 'exists:payment_methods,id'],
            'metode.*.nama' => ['required', 'string', 'max:100'],
            'metode.*.tipe' => ['required', 'string', 'max:50'],
            'metode.*.ikon' => ['required', 'string', 'max:16'],
            'metode.*.detail' => ['required', 'string', 'max:150'],
            'metode.*.instruksi' => ['required', 'string', 'max:250'],
            'metode.*.aktif' => ['nullable'],
        ]);

        foreach ($validated['metode'] as $index => $m) {
            PaymentMethod::where('id', $m['id'])->update([
                'nama' => trim($m['nama']),
                'tipe' => trim($m['tipe']),
                'ikon' => trim($m['ikon']),
                'detail' => trim($m['detail']),
                'instruksi' => trim($m['instruksi']),
                'aktif' => isset($m['aktif']) && (string) $m['aktif'] === '1',
                'urutan' => $index + 1,
            ]);
        }

        return redirect()
            ->route('pengelola.pembayaran')
            ->with('sukses', 'Pengaturan metode pembayaran berhasil disimpan ke database.');
    }

    private function validateProduk(Request $request): array
    {
        return $request->validate([
            'nama' => ['required', 'string', 'max:100'],
            'kategori' => ['required', 'string', 'max:50'],
            'harga' => ['required', 'integer', 'min:500'],
            'stok' => ['required', 'integer', 'min:0'],
            'ikon' => ['required', 'string', 'max:16'],
            'gambar' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:2048'],
            'toko' => ['required', 'string', 'max:100'],
            'deskripsi' => ['required', 'string', 'max:1000'],
            'is_featured' => ['nullable'],
            'hapus_gambar' => ['nullable'],
        ], [
            'nama.required' => 'Nama produk wajib diisi.',
            'kategori.required' => 'Kategori wajib dipilih.',
            'harga.required' => 'Harga produk wajib diisi.',
            'harga.min' => 'Harga minimal Rp500.',
            'stok.required' => 'Stok produk wajib diisi.',
            'ikon.required' => 'Ikon/emoji produk wajib diisi.',
            'gambar.image' => 'File harus berupa gambar.',
            'gambar.mimes' => 'Format gambar harus JPG, JPEG, PNG, atau WEBP.',
            'gambar.max' => 'Ukuran foto maksimal 2 MB.',
            'toko.required' => 'Nama toko wajib diisi.',
            'deskripsi.required' => 'Deskripsi produk wajib diisi.',
        ]);
    }

    private function uniqueSlug(string $nama, ?int $ignoreId = null): string
    {
        $base = Str::slug($nama) ?: 'produk';
        $slug = $base;
        $counter = 2;

        while (
            Product::query()
                ->where('slug', $slug)
                ->when($ignoreId, fn ($q) => $q->where('id', '!=', $ignoreId))
                ->exists()
        ) {
            $slug = "{$base}-{$counter}";
            $counter++;
        }

        return $slug;
    }
}
