# Web App Ticketing — Wisata The Nice Park Rumpin

Aplikasi pemesanan tiket wisata berbasis web untuk **Tiket Masuk Umum** dan **Paket Kunjungan Sekolah** (dengan alur persetujuan admin), autentikasi email & **Login dengan Google (Laravel Socialite)**, pembayaran online melalui **Midtrans Snap Sandbox**, penerbitan **E-Ticket (QR Code & PDF)** otomatis, **Check-In QR Kamera di Loket**, serta **Laporan Penjualan PDF & CSV**.

---

## Fitur Utama

1. **Katalog Wisata Publik**: Menampilkan daftar dan detail Tiket Umum maupun Paket Kunjungan Sekolah secara transparan beserta galeri wahana, satwa, kuliner, syarat kunjungan, dan *Quick Booking Bar*.
2. **Autentikasi & Login dengan Google**: Registrasi & login email standar serta OAuth **Masuk/Daftar dengan Google** (otomatis menampilkan foto profil Google di Navbar).
3. **Pemesanan Tiket Umum**: Perhitungan total biaya otomatis di sisi server (`$product->price * $quantity`), validasi hari Weekday vs Weekend, status `pending_payment`, dan siap dibayar via Midtrans Snap.
4. **Pengajuan Paket Kunjungan Sekolah**:
   - Validasi minimal peserta & minimal H-3 sebelum tanggal kunjungan.
   - Pesanan disimpan dengan status `pending_approval` dan tidak dapat dibayar sebelum disetujui Admin.
   - Admin meninjau pengajuan: **Setujui** (`approved`) atau **Tolak** (`rejected` beserta catatan alasan penolakan).
5. **Pembayaran Midtrans Sandbox & Verifikasi Server-Side**:
   - **Webhook Notification Endpoint** (`POST /payments/midtrans-notification`) dengan validasi `signature_key` SHA-512 dan verifikasi kecocokan nominal `gross_amount`.
   - **Verifikasi Server-Side Langsung** (`POST /orders/{order}/check-payment` via `\Midtrans\Transaction::status`) untuk pengujian di `localhost` tanpa `ngrok`.
6. **Penerbitan E-Ticket Otomatis, Check-In QR Kamera & Pembatalan**:
   - E-Ticket diterbitkan secara idempoten (`firstOrCreate`) saat pembayaran terverifikasi `settlement`/`capture`, lengkap dengan QR Code SVG & unduh PDF.
   - Halaman **Cek Tiket Admin** mendukung input kode manual dan **Scan QR Code via Kamera** (`html5-qrcode`) untuk validasi *check-in* (`valid` &rarr; `used`), lengkap dengan pencegahan duplikasi dan blokir tiket kedaluwarsa.
   - Pelanggan dapat membatalkan pesanan belum lunas miliknya sendiri (`cancelled`) dengan konfirmasi SweetAlert2.
7. **Dashboard Grafik, Manajemen Produk (Upload Foto), & Laporan PDF/CSV**:
   - Dashboard Admin dilengkapi grafik pendapatan 7 hari terakhir & komposisi pesanan (Chart.js).
   - CRUD Produk mendukung unggah & ganti foto poster produk dengan *live preview*.
   - Laporan Penjualan berdasarkan rentang tanggal & kategori lengkap dengan **Export PDF** dan **Export CSV (Excel)**.
8. **Otorisasi Peran & Kepemilikan Data (`403 Forbidden`)**:
   - Middleware `admin` melindungi seluruh `/admin/*`, middleware `customer` membatasi pembuatan pesanan hanya untuk pelanggan, dan `OrderPolicy` memblokir akses silang antar pelanggan.

---

## Persyaratan & Instalasi

1. **Salin file environment & pasang dependensi**:
   ```bash
   cp .env.example .env
   composer install
   npm install && npm run build
   php artisan key:generate
   php artisan storage:link
   ```

2. **Konfigurasi Database, Midtrans Sandbox, & Google OAuth di `.env`**:
   ```dotenv
   APP_URL=http://localhost:8000

   DB_CONNECTION=mysql
   DB_HOST=127.0.0.1
   DB_PORT=3306
   DB_DATABASE=web_app_ticketing_the_nice_park_rumpin
   DB_USERNAME=root
   DB_PASSWORD=

   MIDTRANS_MERCHANT_ID=Gxxxxxxxxx
   MIDTRANS_CLIENT_KEY=SB-Mid-client-xxxxxxxxxxxx
   MIDTRANS_SERVER_KEY=SB-Mid-server-xxxxxxxxxxxx
   MIDTRANS_IS_PRODUCTION=false
   MIDTRANS_IS_SANITIZED=true
   MIDTRANS_IS_3DS=true

   GOOGLE_CLIENT_ID=your-google-client-id.apps.googleusercontent.com
   GOOGLE_CLIENT_SECRET=your-google-client-secret
   GOOGLE_REDIRECT_URI="${APP_URL}/auth/google/callback"
   ```

3. **Jalankan Migrasi & Seeder**:
   ```bash
   php artisan migrate:fresh --seed
   php artisan config:clear
   ```

---

## Akun Bawaan Seeder (`DatabaseSeeder`)

| Peran | Email | Kata Sandi | Keterangan |
| :--- | :--- | :--- | :--- |
| **Administrator** | `admin@nicepark.test` | `password` | Akses penuh ke Panel Admin (`/admin/dashboard`) |
| **Pelanggan A** | `budi@nicepark.test` | `password` | Pelanggan untuk uji pemesanan & *ownership check* |
| **Pelanggan B** | `siti@nicepark.test` | `password` | Pelanggan pembanding untuk uji akses silang (`403 Forbidden`) |

---

## Pengujian Otomatis

Jalankan seluruh pengujian fitur dan otorisasi dengan perintah:

```bash
php artisan test
```
