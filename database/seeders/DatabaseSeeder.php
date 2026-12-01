<?php

namespace Database\Seeders;

use App\Models\Discount;
use App\Models\Product;
use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // 1. Akun Admin & Staf Karyawan
        User::updateOrCreate(
            ['email' => 'admin@nicepark.test'],
            [
                'name' => 'Admin The Nice Park Rumpin',
                'password' => Hash::make('password'),
                'phone' => '08111000100',
                'role' => 'admin',
                'is_active' => true,
                'email_verified_at' => now(),
            ]
        );

        User::updateOrCreate(
            ['email' => 'loket@nicepark.test'],
            [
                'name' => 'Dimas Petugas Loket',
                'password' => Hash::make('password'),
                'phone' => '08111000200',
                'role' => 'petugas_loket',
                'is_active' => true,
                'email_verified_at' => now(),
            ]
        );

        User::updateOrCreate(
            ['email' => 'marketing@nicepark.test'],
            [
                'name' => 'Rina Staf Marketing',
                'password' => Hash::make('password'),
                'phone' => '08111000300',
                'role' => 'staf_marketing',
                'is_active' => true,
                'email_verified_at' => now(),
            ]
        );

        // 2. Dua Akun Pelanggan (untuk pengujian Ownership Authorization)
        User::updateOrCreate(
            ['email' => 'budi@nicepark.test'],
            [
                'name' => 'Budi Santoso',
                'password' => Hash::make('password'),
                'phone' => '081211112222',
                'role' => 'customer',
                'email_verified_at' => now(),
            ]
        );

        User::updateOrCreate(
            ['email' => 'siti@nicepark.test'],
            [
                'name' => 'Siti Aminah',
                'password' => Hash::make('password'),
                'phone' => '081333334444',
                'role' => 'customer',
                'email_verified_at' => now(),
            ]
        );

        // 3. Produk Wisata (2 Tiket Umum Harga Resmi & 2 Paket Kunjungan Sekolah Diskon Rombongan 20%)
        $products = [
            [
                'name' => 'Tiket Masuk Umum (Weekday)',
                'type' => 'general_ticket',
                'price' => 30000,
                'discount_percentage' => 0,
                'min_participants' => 1,
                'max_participants' => 19,
                'description' => 'Tiket masuk reguler kawasan wisata The Nice Park Rumpin untuk kunjungan hari Senin sampai Jumat (di luar hari libur nasional). Termasuk akses area taman bermain, mini zoo, dan spot foto tematik.',
                'terms' => "1. Berlaku untuk kunjungan hari Senin - Jumat (bukan tanggal merah/libur nasional).\n2. Maksimal pembelian 19 tiket per transaksi (untuk 20 orang atau lebih, silakan gunakan Paket Rombongan Sekolah).\n3. Anak dengan tinggi badan di atas 80 cm wajib memiliki tiket penuh.\n4. Tiket hanya berlaku pada tanggal kunjungan yang dipilih.",
                'is_active' => true,
            ],
            [
                'name' => 'Tiket Masuk Umum (Weekend & Hari Libur)',
                'type' => 'general_ticket',
                'price' => 35000,
                'discount_percentage' => 0,
                'min_participants' => 1,
                'max_participants' => 19,
                'description' => 'Tiket masuk reguler kawasan wisata The Nice Park Rumpin khusus hari Sabtu, Minggu, dan Hari Libur Nasional. Termasuk akses area playground lengkap, interaksi satwa mini zoo, dan seluruh spot foto.',
                'terms' => "1. Berlaku untuk kunjungan hari Sabtu, Minggu, dan Hari Libur Nasional.\n2. Maksimal pembelian 19 tiket per transaksi (untuk 20 orang atau lebih, silakan gunakan Paket Rombongan Sekolah).\n3. Anak dengan tinggi badan di atas 80 cm wajib memiliki tiket penuh.\n4. E-Ticket wajib ditunjukkan kepada petugas gerbang saat kedatangan.",
                'is_active' => true,
            ],
            [
                'name' => 'Paket Edukasi Ceria TK & SD',
                'type' => 'school_package',
                'price' => 65000,
                'discount_percentage' => 0,
                'min_participants' => 20,
                'max_participants' => null,
                'description' => 'Paket kunjungan edukasi khusus rombongan siswa TK dan SD. Sudah termasuk tiket masuk terusan, pemandu edukasi satwa & tanaman (tour guide), pakan satwa, makan siang kotak (lunch box), dan akses aula berkumpul.',
                'terms' => "1. Minimal pemesanan 20 peserta siswa.\n2. Pengajuan wajib disetujui oleh Admin/Staf Marketing sebelum pembayaran dilakukan.\n3. Gratis 2 tiket pendamping guru untuk setiap kelipatan 20 siswa.\n4. Pemesanan diajukan minimal H-3 sebelum tanggal kunjungan.",
                'is_active' => true,
            ],
            [
                'name' => 'Paket Eksplorasi Alam SMP & SMA',
                'type' => 'school_package',
                'price' => 75000,
                'discount_percentage' => 0,
                'min_participants' => 20,
                'max_participants' => null,
                'description' => 'Paket studi lapangan dan rekreasi alam untuk rombongan siswa SMP dan SMA. Mencakup tiket masuk kawasan, sesi edukasi konservasi & agrowisata, fun outbound ringan, makan siang, serta spanduk dokumentasi sekolah.',
                'terms' => "1. Minimal pemesanan 20 peserta siswa.\n2. Pengajuan jadwal dan kuota rombongan wajib melalui persetujuan Admin/Staf Marketing.\n3. Pembayaran dilakukan secara online melalui sistem setelah status pengajuan disetujui.\n4. Pemesanan diajukan minimal H-3 sebelum tanggal kunjungan.",
                'is_active' => true,
            ],
        ];

        foreach ($products as $product) {
            Product::updateOrCreate(
                ['name' => $product['name']],
                $product
            );
        }

        // 4. Promo & Diskon Terjadwal (Dikelola & Dikustomisasi oleh Admin)
        $discounts = [
            [
                'name' => 'Promo Rombongan Sekolah',
                'percentage' => 20,
                'applicable_type' => 'school_package',
                'min_quantity' => 20,
                'starts_at' => now()->subDay(),
                'ends_at' => now()->addMonths(6),
                'description' => 'Potongan khusus 20% untuk seluruh pengajuan Paket Kunjungan Sekolah minimal 20 peserta.',
                'is_active' => true,
            ],
            [
                'name' => 'Promo Liburan Keluarga',
                'percentage' => 10,
                'applicable_type' => 'general_ticket',
                'min_quantity' => 5,
                'starts_at' => now()->subDay(),
                'ends_at' => now()->addMonth(),
                'description' => 'Diskon 10% otomatis untuk pembelian Tiket Umum minimal 5 tiket dalam satu transaksi.',
                'is_active' => true,
            ],
        ];

        foreach ($discounts as $discount) {
            Discount::updateOrCreate(
                ['name' => $discount['name']],
                $discount
            );
        }
    }
}
