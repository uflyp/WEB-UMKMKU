# Panduan Deploy Produksi — UMKMKU

Aplikasi ini sudah siap dijalankan di lingkungan produksi dengan database permanen (SQLite / MySQL), autentikasi Laravel, upload foto produk, manajemen pesanan, SEO meta tags, dan `sitemap.xml`.

## 1. Persiapan Server
- PHP 8.2+ dengan ekstensi: `pdo`, `mbstring`, `openssl`, `fileinfo`, `ctype`, `xml`, `json`.
- Composer 2.x.
- Database MySQL / MariaDB (disarankan untuk produksi) atau SQLite.

## 2. Langkah Deploy (VPS / cPanel / Railway)

```bash
# 1. Install dependency produksi
composer install --no-dev --optimize-autoloader

# 2. Siapkan environment
cp .env.production.example .env
php artisan key:generate

# 3. Edit .env:
#    - APP_URL=https://domain-anda.com
#    - DB_* sesuai database server Anda
#    - UMKM_WA_NUMBER=628xxxxxxxxxx
#    - UMKM_ADMIN_PASSWORD & UMKM_OWNER_PASSWORD yang kuat

# 4. Jalankan migrasi & data awal
php artisan migrate --force
php artisan db:seed --force

# 5. Aktifkan link storage agar foto produk yang diunggah bisa diakses publik
php artisan storage:link

# 6. Optimasi cache produksi
php artisan config:cache
php artisan route:cache
php artisan view:cache
```

## 3. Catatan Keamanan Produksi
- Pastikan `APP_ENV=production` dan `APP_DEBUG=false`.
- Kotak akun demo di halaman `/login` otomatis **disembunyikan** saat `APP_ENV=production`.
- Arahkan **document root** web server (Nginx / Apache / cPanel) ke folder `public/`, bukan root proyek.
- Daftarkan `https://domain-anda.com/sitemap.xml` ke Google Search Console agar katalog mudah ditemukan di pencarian.

## 4. Checklist Siap Dipasarkan
- [ ] Ganti `UMKM_WA_NUMBER` dengan nomor WhatsApp bisnis aktif.
- [ ] Login ke `/pengelola/pembayaran` dan isi nomor rekening / e-wallet asli.
- [ ] Unggah foto produk asli melalui `/pengelola` agar tampilan lebih menarik.
- [ ] Aktifkan SSL / HTTPS di domain Anda.
