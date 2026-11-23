<?php

namespace Database\Seeders;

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
        // 1. Akun Admin
        User::updateOrCreate(
            ['email' => 'admin@nicepark.test'],
            [
                'name' => 'Admin The Nice Park Rumpin',
                'password' => Hash::make('password'),
                'phone' => '08111000100',
                'role' => 'admin',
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

        // 3. Produk Wisata (2 Tiket Umum & 2 Paket Kunjungan Sekolah)
        $products = [
            [
                'name' => 'Tiket Masuk Umum (Weekday)',
                'type' => 'general_ticket',
                'price' => 30000,
                'min_participants' => 1,
                'description' => 'Tiket masuk reguler kawasan wisata The Nice Park Rumpin untuk kunjungan hari Senin sampai Jumat (di luar hari libur nasional). Termasuk akses area taman bermain, mini zoo, dan spot foto tematik.',
                'terms' => "1. Berlaku untuk kunjungan hari Senin - Jumat (bukan tanggal merah/libur nasional).\n2. Anak dengan tinggi badan di atas 80 cm wajib memiliki tiket penuh.\n3. Tiket hanya berlaku pada tanggal kunjungan yang dipilih.\n4. Dilarang membawa makanan berat dari luar area wisata.",
                'is_active' => true,
            ],
            [
                'name' => 'Tiket Masuk Umum (Weekend & Hari Libur)',
                'type' => 'general_ticket',
                'price' => 40000,
                'min_participants' => 1,
                'description' => 'Tiket masuk reguler kawasan wisata The Nice Park Rumpin khusus hari Sabtu, Minggu, dan Hari Libur Nasional. Termasuk akses area playground lengkap, interaksi satwa mini zoo, dan seluruh spot foto.',
                'terms' => "1. Berlaku untuk kunjungan hari Sabtu, Minggu, dan Hari Libur Nasional.\n2. Anak dengan tinggi badan di atas 80 cm wajib memiliki tiket penuh.\n3. E-Ticket wajib ditunjukkan kepada petugas gerbang saat kedatangan.\n4. Tiket yang sudah dibeli tidak dapat diuangkan kembali (non-refundable).",
                'is_active' => true,
            ],
            [
                'name' => 'Paket Edukasi Ceria TK & SD',
                'type' => 'school_package',
                'price' => 65000,
                'min_participants' => 25,
                'description' => 'Paket kunjungan edukasi khusus rombongan siswa TK dan SD. Sudah termasuk tiket masuk terusan, pemandu edukasi satwa & tanaman (tour guide), pakan satwa, makan siang kotak (lunch box), dan akses aula berkumpul.',
                'terms' => "1. Minimal pemesanan 25 peserta siswa.\n2. Pengajuan wajib disetujui oleh Admin The Nice Park Rumpin sebelum pembayaran dilakukan.\n3. Gratis 2 tiket pendamping guru untuk setiap kelipatan 25 siswa.\n4. Pemesanan diajukan minimal H-3 sebelum tanggal kunjungan.",
                'is_active' => true,
            ],
            [
                'name' => 'Paket Eksplorasi Alam SMP & SMA',
                'type' => 'school_package',
                'price' => 75000,
                'min_participants' => 30,
                'description' => 'Paket studi lapangan dan rekreasi alam untuk rombongan siswa SMP dan SMA. Mencakup tiket masuk kawasan, sesi edukasi konservasi & agrowisata, fun outbound ringan, makan siang prasmanan/kotak, serta spanduk dokumentasi sekolah.',
                'terms' => "1. Minimal pemesanan 30 peserta siswa.\n2. Pengajuan jadwal dan kuota rombongan wajib melalui persetujuan Admin.\n3. Pembayaran dilakukan secara online melalui sistem setelah status pengajuan disetujui.\n4. Sekolah wajib menunjuk 1 orang Penanggung Jawab (PIC) yang aktif dihubungi.",
                'is_active' => true,
            ],
        ];

        foreach ($products as $product) {
            Product::updateOrCreate(
                ['name' => $product['name']],
                $product
            );
        }
    }
}
