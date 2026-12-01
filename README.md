# Web App Ticketing — Wisata The Nice Park Rumpin

Aplikasi pemesanan tiket wisata berbasis web menggunakan **Laravel MVC** untuk **Tiket Masuk Umum** dan **Paket Kunjungan Sekolah** (dengan alur persetujuan admin), autentikasi Email, **Google OAuth (Laravel Socialite)** & **WhatsApp OTP (Fonnte API)**, pembayaran online via **Midtrans Snap Sandbox**, penerbitan **E-Ticket (QR Code & PDF)** otomatis, **Kasir Loket POS Walk-In + Struk Thermal**, **Promo & Diskon Terjadwal**, **Jadwal Kedatangan Sekolah**, **Notifikasi WA & Email Otomatis**, serta **Laporan Penjualan PDF & CSV**.

---

## Fitur Utama

1. **Katalog Wisata Publik & Harga Resmi**:
   - Menampilkan daftar dan detail **Tiket Masuk Umum** (Weekday `Rp 30.000`, Weekend & Hari Libur `Rp 35.000`, maksimal **19 tiket/transaksi** untuk non-rombongan) dan **Paket Kunjungan Sekolah** (mulai 20 peserta).
   - Dilengkapi *Quick Booking Bar*, galeri wahana & satwa, kuliner foodcourt, panduan 3 langkah pemesanan, FAQ interaktif, peta Google Maps, dan tombol *Floating WhatsApp*.
2. **Autentikasi Multi-Metode**:
   - Registrasi & login Email standar (Laravel Breeze).
   - **Login/Daftar dengan Google OAuth** (`laravel/socialite`) lengkap dengan avatar profil.
   - **Login/Daftar dengan WhatsApp OTP** melalui **Fonnte API** (dilengkapi rate limiter & mode simulasi lokal).
3. **Promo & Diskon Terjadwal (Kustom oleh Admin)**:
   - Admin dapat mengatur nama promo, persentase diskon (`1%–90%`), target kategori (`Semua Produk`, `Tiket Umum`, `Paket Sekolah`), minimal tiket, dan rentang waktu berlaku (`starts_at` – `ends_at`) di `/admin/discounts`.
   - Seluruh perhitungan subtotal, diskon, dan total biaya dilakukan 100% di sisi server.
4. **Pengajuan Paket Kunjungan Sekolah & Jadwal Kedatangan**:
   - Validasi minimal peserta & minimal H-3 sebelum tanggal kunjungan.
   - Pesanan berstatus `pending_approval` hingga ditinjau oleh **Admin / Staf Marketing** (**Setujui** atau **Tolak** dengan catatan).
   - Halaman **Jadwal Sekolah** (`/admin/school-schedule`) menampilkan agenda kedatangan rombongan per tanggal (*Hari Ini*, *7 Hari*, *Bulan Ini*) lengkap dengan tombol **Chat WA PIC**.
5. **Pembayaran Midtrans Sandbox & Verifikasi Server-Side**:
   - **Webhook Notification Endpoint** (`POST /payments/midtrans-notification`) dengan validasi `signature_key` SHA-512 dan verifikasi kecocokan `gross_amount`.
   - **Verifikasi Server-Side Langsung** (`POST /orders/{order}/check-payment` via `\Midtrans\Transaction::status`) untuk pengujian di `localhost` tanpa `ngrok`.
6. **E-Ticket Otomatis, Check-In QR Kamera & Notifikasi WA/Email**:
   - E-Ticket bergaya *boarding pass* diterbitkan otomatis secara idempoten (`firstOrCreate`) lengkap dengan QR Code SVG, mode cetak bersih, unduh PDF, serta status otomatis **Hangus / Kedaluwarsa** bila melewati tanggal kunjungan.
   - Halaman **Cek & Scan Tiket** (`/admin/tickets/verify`) mendukung input kode manual dan **Scan QR Kamera** (`html5-qrcode`) khusus kunjungan hari H (anti duplikasi & blokir tiket lampau/masa depan).
   - **Notifikasi WhatsApp & Email Otomatis**: Pengingat kunjungan hari H (`php artisan tickets:send-visit-reminders`, terjadwal pukul `07:00 WIB` + tombol pemicu manual di panel Admin), notifikasi WA saat pengajuan sekolah disetujui/ditolak, dan notifikasi WA saat pembayaran lunas.
7. **Kasir Loket (POS Walk-In) & Struk Thermal**:
   - Petugas Loket & Admin dapat melayani pembelian tiket langsung di gerbang (`/admin/pos`) dengan pembayaran **Tunai (kalkulator kembalian otomatis)** atau **QRIS Loket**, langsung menerbitkan E-Ticket, mencetak **Struk Thermal 58mm/80mm** (`/admin/pos/{order}/receipt`), dan menyatu ke Laporan Penjualan.
8. **Manajemen Peran Staf (RBAC), Audit Trail & Laporan Penjualan**:
   - Isolasi hak akses ketat (`403 Forbidden`) untuk 4 peran: `admin`, `staf_marketing`, `petugas_loket`, dan `customer`, serta `OrderPolicy` untuk kepemilikan pesanan.
   - **Dashboard Grafik** (Chart.js), **Kelola Karyawan** (`/admin/staff`), **Log Aktivitas** (`/admin/activity-logs`), dan **Laporan Penjualan PDF & CSV** (`/admin/reports`).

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

2. **Konfigurasi `.env` (Database, Midtrans Sandbox, Google OAuth, Fonnte WA, & Email SMTP)**:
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

   FONNTE_TOKEN=your-fonnte-device-token
   FONNTE_API_URL=https://api.fonnte.com/send

   MAIL_MAILER=log
   # Untuk Gmail SMTP asli, ubah MAIL_MAILER=smtp, MAIL_HOST=smtp.gmail.com, MAIL_PORT=587, dan isi App Password
   ```

3. **Jalankan Migrasi & Seeder**:
   ```bash
   php artisan migrate:fresh --seed
   php artisan config:clear
   ```

4. **Menjalankan Scheduler Pengingat Harian (Opsional)**:
   ```bash
   php artisan schedule:work
   # Atau jalankan manual:
   php artisan tickets:send-visit-reminders
   ```

---

## Akun Bawaan Seeder (`DatabaseSeeder`)

| Peran | Email | Kata Sandi | Keterangan |
| :--- | :--- | :--- | :--- |
| **Administrator** | `admin@nicepark.test` | `password` | Akses penuh ke seluruh fitur Panel Admin (`/admin/dashboard`) |
| **Staf Marketing** | `marketing@nicepark.test` | `password` | Meninjau Pengajuan Sekolah, Jadwal Sekolah, & memantau Pesanan |
| **Petugas Loket** | `loket@nicepark.test` | `password` | Kasir Loket POS Walk-In, Cetak Struk Thermal, & Scan QR Check-In |
| **Pelanggan A** | `budi@nicepark.test` | `password` | Pelanggan untuk uji pemesanan & *ownership check* |
| **Pelanggan B** | `siti@nicepark.test` | `password` | Pelanggan pembanding untuk uji akses silang (`403 Forbidden`) |

---

## Pengujian Otomatis

Jalankan seluruh pengujian fitur, keamanan, dan otorisasi (**51 test / 311 assertions**) dengan perintah:

```bash
php artisan test
```
