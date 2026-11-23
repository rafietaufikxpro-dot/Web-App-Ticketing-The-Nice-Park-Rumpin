# Dokumen Pra-Development
## Web App Ticketing – Wisata The Nice Park Rumpin

**Teknologi Utama:** Laravel (MVC, Blade, Eloquent ORM), Midtrans Sandbox  
**Ruang Lingkup:** Pemesanan Tiket Umum, Pengajuan Paket Kunjungan Sekolah, Pembayaran Online, Penerbitan E-Ticket, dan Manajemen Admin.

---

## 1. Kesimpulan Kebutuhan Aplikasi (Product Backlog)

### 1.1 Ringkasan Masalah Client
Berdasarkan *client brief* pengelola **Wisata The Nice Park Rumpin**, proses pemesanan yang masih berjalan secara manual menimbulkan beberapa kendala operasional:
1. Pengunjung harus menghubungi petugas secara manual untuk menanyakan pilihan paket, harga, dan cara pemesanan.
2. Untuk rombongan sekolah, petugas harus mencatat data sekolah, penanggung jawab, tanggal kunjungan, dan jumlah peserta secara manual sebelum memberikan konfirmasi dan arahan pembayaran.
3. Ketika banyak pemesanan masuk bersamaan, pengelola kesulitan memastikan seluruh pesanan tercatat dengan akurat dan pembayaran diperiksa tepat waktu.
4. Pengunjung tidak dapat memantau status pesanan secara mandiri dan harus kembali menghubungi petugas.

### 1.2 Tujuan Aplikasi
* Memudahkan pengunjung membeli tiket umum dan memesan paket kunjungan sekolah secara online.
* Menyediakan informasi tiket, paket wisata, harga, dan ketentuan kunjungan secara jelas.
* Memusatkan pencatatan pesanan agar lebih rapi dan meminimalkan kesalahan pencatatan.
* Memudahkan admin meninjau, menyetujui, atau menolak pengajuan kunjungan sekolah sebelum tahap pembayaran.
* Menerbitkan e-ticket secara otomatis setelah pembayaran terverifikasi oleh server.

### 1.3 Product Backlog

| ID | Modul / Epic | User Story | Prioritas |
| :--- | :--- | :--- | :--- |
| **BL-01** | Autentikasi & Otorisasi | Sebagai pengunjung/admin, saya ingin dapat melakukan registrasi, login, dan logout agar sistem dapat membedakan hak akses peran serta melindungi kepemilikan data pesanan. | Tinggi |
| **BL-02** | Katalog Wisata | Sebagai pengunjung, saya ingin melihat daftar dan detail tiket umum maupun paket sekolah beserta harga dan ketentuan kunjungan secara jelas tanpa harus bertanya ke petugas. | Tinggi |
| **BL-03** | Manajemen Produk (Admin) | Sebagai admin, saya ingin melakukan CRUD (Tambah, Lihat, Ubah, Hapus) data tiket umum dan paket sekolah agar informasi katalog selalu akurat. | Tinggi |
| **BL-04** | Pemesanan Tiket Umum | Sebagai pelanggan, saya ingin memilih tiket umum, menentukan tanggal kunjungan dan jumlah tiket, lalu mendapatkan perhitungan total biaya otomatis dari server agar bisa langsung membayar online. | Tinggi |
| **BL-05** | Pengajuan Paket Sekolah | Sebagai pelanggan (perwakilan sekolah), saya ingin mengajukan pemesanan paket sekolah dengan mengisi data sekolah, penanggung jawab, tanggal kunjungan, dan jumlah peserta untuk ditinjau admin. | Tinggi |
| **BL-06** | Persetujuan Paket Sekolah (Admin) | Sebagai admin, saya ingin meninjau, menyetujui, atau menolak pengajuan kunjungan sekolah sebelum pelanggan melakukan pembayaran agar jadwal dan kapasitas rombongan terkontrol. | Tinggi |
| **BL-07** | Pembayaran Online | Sebagai pelanggan, saya ingin membayar pesanan tiket umum (atau paket sekolah yang sudah disetujui) secara online melalui Midtrans Sandbox. | Tinggi |
| **BL-08** | Verifikasi Pembayaran & E-Ticket | Sebagai sistem/pelanggan, setelah pembayaran diverifikasi oleh server, sistem menerbitkan e-ticket secara otomatis agar pelanggan tidak perlu menunggu pengecekan manual. | Tinggi |
| **BL-09** | Riwayat & Monitoring Pesanan | Sebagai pelanggan, saya ingin melihat riwayat dan status pesanan saya sendiri; sebagai admin, saya ingin memantau seluruh pesanan dan status pembayarannya di satu dashboard. | Sedang |

---

## 2. Daftar Fitur dan Matriks Hak Akses

Aplikasi menerapkan otorisasi berbasis peran (*Role-Based Access Control*) dan otorisasi kepemilikan data (*Ownership Authorization*) menggunakan Middleware serta Policy/Gate di Laravel.

| Kategori Fitur | Fitur Spesifik | Pengunjung (Guest) | Pelanggan (Customer) | Admin | Batasan Akses & Kepemilikan Data |
| :--- | :--- | :---: | :---: | :---: | :--- |
| **Autentikasi** | Register, Login, Logout | Ya (Reg/Login) | Ya (Logout) | Ya (Logout) | Pengunjung diarahkan ke halaman login sebelum melakukan pemesanan. |
| **Katalog** | Melihat daftar & detail tiket umum serta paket sekolah | Ya | Ya | Ya | Dapat diakses publik untuk transparansi harga dan ketentuan kunjungan. |
| **Manajemen Produk** | CRUD tiket umum & paket sekolah | Tidak | Tidak | Ya | Dilindungi middleware khusus peran `admin`. |
| **Tiket Umum** | Membuat pesanan tiket umum | Tidak | Ya | Tidak | Perhitungan total biaya wajib dilakukan di sisi server. |
| **Paket Sekolah** | Mengajukan pemesanan paket sekolah | Tidak | Ya | Tidak | Wajib mengisi nama sekolah, penanggung jawab, tanggal kunjungan, dan jumlah peserta. |
| **Persetujuan Sekolah** | Meninjau, menyetujui, atau menolak pengajuan sekolah | Tidak | Tidak | Ya | Hanya admin yang dapat mengubah status menjadi `approved` atau `rejected`. |
| **Pembayaran** | Melakukan pembayaran via Midtrans Sandbox | Tidak | Ya (Milik Sendiri) | Tidak | **Kepemilikan:** Pelanggan hanya dapat membayar pesanan miliknya sendiri (`order.user_id == auth.id`). Paket sekolah hanya dapat dibayar jika berstatus disetujui admin. |
| **E-Ticket** | Melihat / mengunduh e-ticket | Tidak | Ya (Milik Sendiri) | Ya (Semua) | **Kepemilikan:** Pelanggan hanya dapat mengakses e-ticket dari pesanan miliknya yang pembayarannya sudah terverifikasi server (`paid`). |
| **Pesanan & Monitoring** | Melihat riwayat & detail pesanan | Tidak | Ya (Milik Sendiri) | Ya (Semua) | **Kepemilikan:** Pelanggan dilarang mengakses detail pesanan pengguna lain (sistem mengembalikan `403 Forbidden`). Admin dapat memantau semua pesanan dan status pembayaran. |

---

## 3. User Flow Pemesanan

### 3.1 Alur Pemesanan Tiket Umum hingga E-Ticket
Pada alur ini, pelanggan dapat langsung melanjutkan ke pembayaran online setelah pesanan dibuat tanpa melalui tahap persetujuan manual dari admin.

```text
[Pelanggan Login]
       |
       v
[Buka Katalog & Pilih Tiket Umum]
       |
       v
[Isi Form: Tanggal Kunjungan & Jumlah Tiket]
       |
       v
[Validasi Input & Hitung Total Biaya di Server] --(Tidak Valid)--> [Tampilkan Pesan Error]
       | (Valid)
       v
[Simpan Pesanan (Status: pending_payment)]
       |
       v
[Lanjut Pembayaran Online (Midtrans Sandbox)]
       |
       v
[Verifikasi Status Pembayaran di Server (Webhook / API Check)]
       |
       +--(Gagal / Expired)--> [Status: failed / expired] --> [Tampil di Riwayat Pesanan]
       |
       v (Berhasil / Settlement)
[Update Status: paid & Terbitkan E-Ticket Otomatis]
       |
       v
[Pelanggan Akses E-Ticket & Riwayat Pesanan]
```

### 3.2 Alur Pemesanan Paket Sekolah (Melalui Persetujuan Admin) hingga E-Ticket
Pada alur ini, pengajuan paket sekolah harus ditinjau dan disetujui terlebih dahulu oleh admin sebelum akses pembayaran Midtrans dibuka untuk pelanggan.

```text
[Pelanggan Login]
       |
       v
[Buka Katalog & Pilih Paket Sekolah]
       |
       v
[Isi Form Pengajuan: Nama Sekolah, Penanggung Jawab, Tanggal Kunjungan, Jumlah Peserta]
       |
       v
[Validasi Input & Hitung Estimasi Biaya di Server] --(Tidak Valid)--> [Tampilkan Pesan Error]
       | (Valid)
       v
[Simpan Pengajuan (Status: pending_approval)]
       |
       v
[Admin Meninjau Pengajuan di Dashboard Admin]
       |
       +--(Ditolak Admin)----> [Status: rejected + Catatan Admin] --> [Pelanggan Lihat Status di Riwayat]
       |
       v (Disetujui Admin)
[Status Berubah: approved / pending_payment]
       |
       v
[Pelanggan Buka Detail Pesanan & Klik Bayar (Midtrans Sandbox)]
       |
       v
[Verifikasi Status Pembayaran di Server (Webhook / API Check)]
       |
       +--(Gagal / Expired)--> [Status: failed / expired] --> [Tampil di Riwayat Pesanan]
       |
       v (Berhasil / Settlement)
[Update Status: paid & Terbitkan E-Ticket Otomatis]
       |
       v
[Pelanggan Akses E-Ticket & Riwayat Pesanan]
```

---

## 4. Perancangan Database (ERD)

*(Catatan: Dokumen ini menyajikan Entity Relationship Diagram / ERD beserta definisi tabel, Primary Key, Foreign Key, dan kardinalitas relasinya sebagai acuan pembuatan Migration dan Model di Laravel.)*

### 4.1 Struktur Entitas dan Atribut

#### 1. Tabel `users` (Pengguna: Admin & Pelanggan)
| Atribut | Tipe Data | Key | Keterangan |
| :--- | :--- | :--- | :--- |
| `id` | BIGINT UNSIGNED | **PK** | ID unik pengguna |
| `name` | VARCHAR(255) | | Nama lengkap |
| `email` | VARCHAR(255) | UNIQUE | Email untuk login |
| `password` | VARCHAR(255) | | Password terenkripsi (hash) |
| `phone` | VARCHAR(20) | | Nomor telepon pengguna |
| `role` | ENUM(`admin`, `customer`) | | Peran untuk hak akses |
| `created_at`, `updated_at` | TIMESTAMP | | Timestamp standar Laravel |

#### 2. Tabel `products` (Tiket Umum & Paket Sekolah)
| Atribut | Tipe Data | Key | Keterangan |
| :--- | :--- | :--- | :--- |
| `id` | BIGINT UNSIGNED | **PK** | ID unik produk |
| `name` | VARCHAR(255) | | Nama tiket umum atau paket sekolah |
| `type` | ENUM(`general_ticket`, `school_package`) | | Kategori jenis produk |
| `price` | DECIMAL(12,2) | | Harga satuan per tiket/peserta |
| `min_participants` | INT | | Minimal jumlah peserta (default: 1) |
| `description` | TEXT | | Deskripsi lengkap produk |
| `terms` | TEXT | | Ketentuan kunjungan wisata |
| `is_active` | BOOLEAN | | Status tampil di katalog |
| `created_at`, `updated_at` | TIMESTAMP | | Timestamp standar Laravel |

#### 3. Tabel `orders` (Pesanan)
| Atribut | Tipe Data | Key | Keterangan |
| :--- | :--- | :--- | :--- |
| `id` | BIGINT UNSIGNED | **PK** | ID unik pesanan |
| `order_code` | VARCHAR(50) | UNIQUE | Kode pesanan (digunakan juga untuk referensi Midtrans) |
| `user_id` | BIGINT UNSIGNED | **FK** | Merujuk ke `users.id` (pemilik pesanan) |
| `product_id` | BIGINT UNSIGNED | **FK** | Merujuk ke `products.id` |
| `order_type` | ENUM(`general_ticket`, `school_package`) | | Jenis pesanan |
| `visit_date` | DATE | | Tanggal kunjungan |
| `quantity` | INT | | Jumlah tiket atau peserta |
| `unit_price` | DECIMAL(12,2) | | Snapshot harga satuan saat pesanan dibuat |
| `total_amount` | DECIMAL(12,2) | | Total biaya hasil perhitungan server |
| `status` | ENUM(`pending_approval`, `approved`, `rejected`, `pending_payment`, `paid`, `expired`, `cancelled`) | | Status alur pesanan |
| `created_at`, `updated_at` | TIMESTAMP | | Timestamp standar Laravel |

#### 4. Tabel `school_submissions` (Detail Pengajuan Paket Sekolah)
| Atribut | Tipe Data | Key | Keterangan |
| :--- | :--- | :--- | :--- |
| `id` | BIGINT UNSIGNED | **PK** | ID unik pengajuan |
| `order_id` | BIGINT UNSIGNED | **FK**, UNIQUE | Merujuk ke `orders.id` |
| `school_name` | VARCHAR(255) | | Nama sekolah / instansi |
| `pic_name` | VARCHAR(255) | | Nama penanggung jawab rombongan |
| `pic_phone` | VARCHAR(20) | | Nomor telepon penanggung jawab |
| `notes` | TEXT (Nullable) | | Catatan tambahan dari pihak sekolah |
| `admin_notes` | TEXT (Nullable) | | Catatan persetujuan atau alasan penolakan |
| `reviewed_by` | BIGINT UNSIGNED (Nullable) | **FK** | Merujuk ke `users.id` (Admin peninjau) |
| `reviewed_at` | TIMESTAMP (Nullable) | | Waktu peninjauan oleh admin |
| `created_at`, `updated_at` | TIMESTAMP | | Timestamp standar Laravel |

#### 5. Tabel `payments` (Pembayaran Midtrans Sandbox)
| Atribut | Tipe Data | Key | Keterangan |
| :--- | :--- | :--- | :--- |
| `id` | BIGINT UNSIGNED | **PK** | ID unik pembayaran |
| `order_id` | BIGINT UNSIGNED | **FK** | Merujuk ke `orders.id` |
| `midtrans_transaction_id` | VARCHAR(100) (Nullable) | | ID transaksi dari Midtrans |
| `snap_token` | VARCHAR(255) (Nullable) | | Token Snap Midtrans |
| `payment_type` | VARCHAR(50) (Nullable) | | Metode pembayaran (VA, QRIS, E-Wallet, dll.) |
| `gross_amount` | DECIMAL(12,2) | | Nominal pembayaran |
| `transaction_status` | VARCHAR(50) | | Status dari Midtrans (`pending`, `settlement`, `expire`, `deny`, `cancel`) |
| `paid_at` | TIMESTAMP (Nullable) | | Waktu pembayaran berhasil diverifikasi |
| `raw_response` | JSON (Nullable) | | Payload respon verifikasi dari server Midtrans |
| `created_at`, `updated_at` | TIMESTAMP | | Timestamp standar Laravel |

#### 6. Tabel `e_tickets` (E-Ticket)
| Atribut | Tipe Data | Key | Keterangan |
| :--- | :--- | :--- | :--- |
| `id` | BIGINT UNSIGNED | **PK** | ID unik e-ticket |
| `order_id` | BIGINT UNSIGNED | **FK**, UNIQUE | Merujuk ke `orders.id` |
| `ticket_code` | VARCHAR(50) | UNIQUE | Kode tiket unik (contoh: `ETIX-NPR-XXXXXX`) |
| `qr_payload` | VARCHAR(255) | | String data untuk pembuatan QR Code |
| `issued_at` | TIMESTAMP | | Waktu penerbitan e-ticket |
| `status` | ENUM(`valid`, `used`, `cancelled`) | | Status penggunaan e-ticket |
| `created_at`, `updated_at` | TIMESTAMP | | Timestamp standar Laravel |

### 4.2 Diagram Relasi Antar Tabel (ERD)

```text
+------------+         +--------------+         +------------+
|   users    | 1     N |    orders    | N     1 |  products  |
| (PK: id)   |--------<| (PK: id)     |>--------| (PK: id)   |
+------------+         | (FK: user_id)|         +------------+
      | 1              | (FK: prod_id)|
      |                +--------------+
      |                  | 1    | 1    | 1
      | (reviewed_by)    |      |      |
      | N                | 0..1 | 1..N | 0..1
      v                  v      v      v
+--------------------+  +----------+  +-----------+
| school_submissions |  | payments |  | e_tickets |
| (PK: id)           |  | (PK: id) |  | (PK: id)  |
| (FK: order_id)     |  | (FK:     |  | (FK:      |
| (FK: reviewed_by)  |  | order_id)|  | order_id) |
+--------------------+  +----------+  +-----------+
```

### 4.3 Penjelasan Kardinalitas Relasi
* **`users` ke `orders` ($1 : N$):** Satu pelanggan dapat membuat banyak pesanan, sedangkan setiap pesanan hanya dimiliki oleh satu pelanggan.
* **`products` ke `orders` ($1 : N$):** Satu produk (tiket umum atau paket sekolah) dapat dipesan dalam banyak transaksi, sedangkan satu pesanan merujuk pada satu produk.
* **`orders` ke `school_submissions` ($1 : 0..1$):** Satu pesanan paket sekolah memiliki tepat satu detail pengajuan sekolah, sedangkan pesanan tiket umum tidak memiliki data di tabel ini ($0$).
* **`users` (Admin) ke `school_submissions` ($1 : N$):** Satu admin dapat meninjau banyak pengajuan paket sekolah melalui relasi `reviewed_by`.
* **`orders` ke `payments` ($1 : 1..N$):** Satu pesanan dapat memiliki satu atau lebih catatan percobaan pembayaran Midtrans (misalnya jika transaksi sebelumnya kedaluwarsa dan pelanggan membuat ulang pembayaran).
* **`orders` ke `e_tickets` ($1 : 0..1$):** Satu pesanan yang pembayarannya telah terverifikasi (`paid`) akan menerbitkan tepat satu e-ticket, sedangkan pesanan yang belum lunas atau ditolak tidak memiliki e-ticket ($0$).