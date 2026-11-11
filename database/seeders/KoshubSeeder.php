<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\User;
use App\Models\Kost;
use App\Models\Kamar;
use App\Models\Penyewa;
use App\Models\Sewa;
use App\Models\Pembayaran;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;

class KoshubSeeder extends Seeder
{
    public function run(): void
    {
        // 1. Admin Web
        $adminWeb = User::updateOrCreate(
            ['email' => 'admin@koshub.id'],
            [
                'name' => 'Admin Utama KosHub',
                'password' => Hash::make('admin123'),
                'role' => 'admin',
                'no_hp' => '08111222333',
                'status_aktif' => true,
            ]
        );

        $pemilikWeb = User::updateOrCreate(
            ['email' => 'owner@koshub.id'],
            [
                'name' => 'Owner Platform KosHub',
                'password' => Hash::make('owner123'),
                'role' => 'pemilik_web',
                'no_hp' => '08111222444',
                'status_aktif' => true,
            ]
        );

        // 2. Satu Akun Pemilik Kost yang Mengelola Seluruh Kost Tersebut
        $pemilik1 = User::updateOrCreate(
            ['email' => 'pemilik.budi@koshub.id'],
            [
                'name' => 'Budi Santoso',
                'password' => Hash::make('password123'),
                'role' => 'pemilik_kost',
                'no_hp' => '081234567891',
                'status_aktif' => true,
            ]
        );

        // Akun Pemilik Kost Cadangan (opsional demo)
        $pemilik2 = User::updateOrCreate(
            ['email' => 'pemilik.dewi@koshub.id'],
            [
                'name' => 'Dewi Lestari',
                'password' => Hash::make('password123'),
                'role' => 'pemilik_kost',
                'no_hp' => '081234567892',
                'status_aktif' => true,
            ]
        );

        // 3. Penyewa (3 Orang)
        $userPenyewa1 = User::updateOrCreate(
            ['email' => 'penyewa.andi@koshub.id'],
            [
                'name' => 'Andi Wijaya',
                'password' => Hash::make('password123'),
                'role' => 'penyewa',
                'no_hp' => '085712345678',
                'status_aktif' => true,
            ]
        );

        $userPenyewa2 = User::updateOrCreate(
            ['email' => 'penyewa.siti@koshub.id'],
            [
                'name' => 'Siti Rahma',
                'password' => Hash::make('password123'),
                'role' => 'penyewa',
                'no_hp' => '085787654321',
                'status_aktif' => true,
            ]
        );

        $userPenyewa3 = User::updateOrCreate(
            ['email' => 'penyewa.dimas@koshub.id'],
            [
                'name' => 'Dimas Arya',
                'password' => Hash::make('password123'),
                'role' => 'penyewa',
                'no_hp' => '085799988877',
                'status_aktif' => true,
            ]
        );

        // Profil Penyewa & Status KTP
        $penyewa1 = Penyewa::updateOrCreate(
            ['user_id' => $userPenyewa1->id],
            [
                'nama_lengkap' => 'Andi Wijaya',
                'no_hp' => '085712345678',
                'jenis_kelamin' => 'L',
                'pekerjaan' => 'Mahasiswa Politeknik Negeri Bengkalis',
                'nik' => '1404011205010001',
                'foto_ktp' => 'ktp/dummy_ktp_andi.jpg',
                'status_verifikasi_ktp' => 'terverifikasi',
                'diverifikasi_oleh' => $adminWeb->id,
                'diverifikasi_pada' => now()->subDays(10),
                'persetujuan_pdp' => true,
            ]
        );

        $penyewa2 = Penyewa::updateOrCreate(
            ['user_id' => $userPenyewa2->id],
            [
                'nama_lengkap' => 'Siti Rahma',
                'no_hp' => '085787654321',
                'jenis_kelamin' => 'P',
                'pekerjaan' => 'Mahasiswi Politeknik Negeri Bengkalis',
                'nik' => '1404025508020002',
                'foto_ktp' => 'ktp/dummy_ktp_siti.jpg',
                'status_verifikasi_ktp' => 'menunggu',
                'catatan_verifikasi' => 'Sedang dalam antrean pengecekan admin.',
                'persetujuan_pdp' => true,
            ]
        );

        $penyewa3 = Penyewa::updateOrCreate(
            ['user_id' => $userPenyewa3->id],
            [
                'nama_lengkap' => 'Dimas Arya',
                'no_hp' => '085799988877',
                'jenis_kelamin' => 'L',
                'pekerjaan' => 'Karyawan Swasta',
                'status_verifikasi_ktp' => 'belum_diunggah',
                'persetujuan_pdp' => false,
            ]
        );

        // ================================================================
        // 4. Data 6 Kost Permintaan User — Semua Dimiliki oleh 1 Akun Pemilik ($pemilik1)
        // Lokasi: Sekitaran Pulau Bengkalis, Riau
        // ================================================================

        // 1. Kost The Maliques I Tipe A (mulai Rp 650.000)
        $kost1 = Kost::updateOrCreate(
            ['slug' => 'kost-the-maliques-i-tipe-a'],
            [
                'pemilik_id' => $pemilik1->id,
                'nama' => 'Kost The Maliques I Tipe A',
                'alamat' => 'Jl. Utama No. 15, Bengkalis Kota, Kec. Bengkalis, Riau',
                'deskripsi' => 'Kost The Maliques I Tipe A menghadirkan hunian nyaman dan eksklusif di pusat Kota Bengkalis. Lokasi strategis dekat perkantoran, pelabuhan, dan pertokoan dengan fasilitas lengkap AC serta kamar mandi dalam.',
                'latitude' => 1.484200,
                'longitude' => 102.133500,
                'jenis' => 'campur',
                'fasilitas' => 'AC, Kamar Mandi Dalam, Kasur Springbed, Wi-Fi 50 Mbps, Dapur Bersama, Parkir Motor & Mobil, CCTV 24 Jam',
                'foto_utama' => 'https://images.unsplash.com/photo-1555854877-bab0e564b8d5?auto=format&fit=crop&w=800&q=80',
                'foto' => [
                    'https://images.unsplash.com/photo-1555854877-bab0e564b8d5?auto=format&fit=crop&w=800&q=80',
                    'https://images.unsplash.com/photo-1522708323590-d24dbb6b0267?auto=format&fit=crop&w=800&q=80',
                ],
                'status_verifikasi' => 'disetujui',
            ]
        );

        // 2. Kost The Maliques II Tipe B Riau (mulai Rp 550.000)
        $kost2 = Kost::updateOrCreate(
            ['slug' => 'kost-the-maliques-ii-tipe-b-riau'],
            [
                'pemilik_id' => $pemilik1->id,
                'nama' => 'Kost The Maliques II Tipe B Riau',
                'alamat' => 'Jl. Kelapapati Tengah, Kec. Bengkalis, Kabupaten Bengkalis, Riau',
                'deskripsi' => 'Kost The Maliques II Tipe B Riau merupakan pilihan hemat dengan kenyamanan maksimal di Kelapapati Tengah. Lingkungan tenang, sejuk, dan aman untuk mahasiswa maupun pekerja.',
                'latitude' => 1.482500,
                'longitude' => 102.131000,
                'jenis' => 'campur',
                'fasilitas' => 'Kipas Angin / AC, Kamar Mandi Dalam, Kasur Busa Berkualitas, Lemari Pakaian, Wi-Fi, Parkir Motor Luas',
                'foto_utama' => 'https://images.unsplash.com/photo-1595526114035-0d45ed16cfbf?auto=format&fit=crop&w=800&q=80',
                'foto' => [
                    'https://images.unsplash.com/photo-1595526114035-0d45ed16cfbf?auto=format&fit=crop&w=800&q=80',
                ],
                'status_verifikasi' => 'disetujui',
            ]
        );

        // 3. Kost The Maliques II Tipe A Riau (mulai Rp 650.000)
        $kost3 = Kost::updateOrCreate(
            ['slug' => 'kost-the-maliques-ii-tipe-a-riau'],
            [
                'pemilik_id' => $pemilik1->id,
                'nama' => 'Kost The Maliques II Tipe A Riau',
                'alamat' => 'Jl. Kelapapati Laut, Kec. Bengkalis, Kabupaten Bengkalis, Riau',
                'deskripsi' => 'Kost The Maliques II Tipe A Riau menyediakan kamar berukuran luas dengan fasilitas pendingin ruangan (AC), water heater, dan sistem keamanan pintu akses kartu.',
                'latitude' => 1.481800,
                'longitude' => 102.129800,
                'jenis' => 'campur',
                'fasilitas' => 'AC Dingin, Kamar Mandi Dalam, Kasur Springbed Queen, Meja Kerja, Wi-Fi Cepat, Dapur Bersama',
                'foto_utama' => 'https://images.unsplash.com/photo-1522708323590-d24dbb6b0267?auto=format&fit=crop&w=800&q=80',
                'foto' => [
                    'https://images.unsplash.com/photo-1522708323590-d24dbb6b0267?auto=format&fit=crop&w=800&q=80',
                ],
                'status_verifikasi' => 'disetujui',
            ]
        );

        // 4. Kost Malik Pramuka Tipe B Riau (mulai Rp 450.000)
        $kost4 = Kost::updateOrCreate(
            ['slug' => 'kost-malik-pramuka-tipe-b-riau'],
            [
                'pemilik_id' => $pemilik1->id,
                'nama' => 'Kost Malik Pramuka Tipe B Riau',
                'alamat' => 'Jl. Pramuka, Kel. Rimba Sekampung, Kec. Bengkalis, Riau',
                'deskripsi' => 'Kost Malik Pramuka Tipe B Riau berlokasi tepat di kawasan Jalan Pramuka Bengkalis. Dekat sarana olahraga, lapangan, dan pusat jajanan kuliner.',
                'latitude' => 1.479500,
                'longitude' => 102.141200,
                'jenis' => 'putra',
                'fasilitas' => 'Kamar Mandi Dalam, Kasur, Lemari, Meja Belajar, Wi-Fi, Dapur Bersama, Area Jemuran Luas',
                'foto_utama' => 'https://images.unsplash.com/photo-1540518614846-7ede433c4b49?auto=format&fit=crop&w=800&q=80',
                'foto' => [
                    'https://images.unsplash.com/photo-1540518614846-7ede433c4b49?auto=format&fit=crop&w=800&q=80',
                ],
                'status_verifikasi' => 'disetujui',
            ]
        );

        // 5. Kost Griya Berkat Yakin (mulai Rp 400.000)
        $kost5 = Kost::updateOrCreate(
            ['slug' => 'kost-griya-berkat-yakin'],
            [
                'pemilik_id' => $pemilik1->id,
                'nama' => 'Kost Griya Berkat Yakin',
                'alamat' => 'Jl. Antara No. 88, Wonosari, Kec. Bengkalis, Riau',
                'deskripsi' => 'Kost Griya Berkat Yakin menawarkan lingkungan tempat tinggal yang bersih, tenang, asri, dan kekeluargaan. Cocok untuk mahasiswi dan karyawati.',
                'latitude' => 1.488000,
                'longitude' => 102.145000,
                'jenis' => 'putri',
                'fasilitas' => 'Kamar Mandi Bersih, Kasur Nyaman, Lemari, Meja Rias, Wi-Fi, Ruang Tamu Bersama, Penjaga Kos',
                'foto_utama' => 'https://images.unsplash.com/photo-1502672260266-1c1ef2d93688?auto=format&fit=crop&w=800&q=80',
                'foto' => [
                    'https://images.unsplash.com/photo-1502672260266-1c1ef2d93688?auto=format&fit=crop&w=800&q=80',
                ],
                'status_verifikasi' => 'disetujui',
            ]
        );

        // 6. Kost Nn Tipe Standar (mulai Rp 350.000)
        $kost6 = Kost::updateOrCreate(
            ['slug' => 'kost-nn-tipe-standar'],
            [
                'pemilik_id' => $pemilik1->id,
                'nama' => 'Kost Nn Tipe Standar',
                'alamat' => 'Jl. Senggoro, Bantan Raya, Kec. Bengkalis, Riau',
                'deskripsi' => 'Kost Nn Tipe Standar merupakan pilihan kos paling terjangkau di Bengkalis dengan fasilitas esensial lengkap dan bebas jam malam.',
                'latitude' => 1.491500,
                'longitude' => 102.152000,
                'jenis' => 'campur',
                'fasilitas' => 'Kamar Mandi Luar Bersih, Kasur Busa Inoac, Lemari Kayu, Meja, Wi-Fi, Parkir Motor',
                'foto_utama' => 'https://images.unsplash.com/photo-1560448204-e02f11c3d0e2?auto=format&fit=crop&w=800&q=80',
                'foto' => [
                    'https://images.unsplash.com/photo-1560448204-e02f11c3d0e2?auto=format&fit=crop&w=800&q=80',
                ],
                'status_verifikasi' => 'disetujui',
            ]
        );

        // ================================================================
        // 5. Data Kamar untuk Setiap Kost (Semua Terhubung ke Kost Pemilik Budi)
        // ================================================================

        // Unit Kamar - Kost The Maliques I Tipe A (mulai Rp 650.000)
        $kamar1 = Kamar::updateOrCreate(
            ['kost_id' => $kost1->id, 'nomor_kamar' => 'A-01'],
            [
                'tipe' => 'Tipe A AC Standard',
                'harga_bulanan' => 650000,
                'ukuran' => '3 x 3.5 m',
                'fasilitas' => 'AC, Kamar Mandi Dalam, Kasur Springbed Single, Meja Belajar, Lemari',
                'foto' => 'https://images.unsplash.com/photo-1522708323590-d24dbb6b0267?auto=format&fit=crop&w=600&q=80',
                'status' => 'terisi',
            ]
        );

        $kamar2 = Kamar::updateOrCreate(
            ['kost_id' => $kost1->id, 'nomor_kamar' => 'A-02'],
            [
                'tipe' => 'Tipe A AC Deluxe',
                'harga_bulanan' => 800000,
                'ukuran' => '3.5 x 4 m',
                'fasilitas' => 'AC, Kamar Mandi Dalam, Water Heater, Kasur Springbed Queen, Meja Kerja',
                'foto' => 'https://images.unsplash.com/photo-1502672260266-1c1ef2d93688?auto=format&fit=crop&w=600&q=80',
                'status' => 'tersedia',
            ]
        );

        $kamar3 = Kamar::updateOrCreate(
            ['kost_id' => $kost1->id, 'nomor_kamar' => 'A-VIP'],
            [
                'tipe' => 'Tipe A VIP Suite',
                'harga_bulanan' => 1000000,
                'ukuran' => '4 x 5 m',
                'fasilitas' => 'Smart TV 32 inch, Kulkas Mini, Water Heater, AC 1 PK, Kasur King Size',
                'foto' => 'https://images.unsplash.com/photo-1595526114035-0d45ed16cfbf?auto=format&fit=crop&w=600&q=80',
                'status' => 'tersedia',
            ]
        );

        // Unit Kamar - Kost The Maliques II Tipe B Riau (mulai Rp 550.000)
        $kamar4 = Kamar::updateOrCreate(
            ['kost_id' => $kost2->id, 'nomor_kamar' => 'B-01'],
            [
                'tipe' => 'Tipe B Standard',
                'harga_bulanan' => 550000,
                'ukuran' => '3 x 3.5 m',
                'fasilitas' => 'Kipas Angin, Kamar Mandi Dalam, Kasur Springbed, Lemari, Meja Belajar',
                'foto' => 'https://images.unsplash.com/photo-1540518614846-7ede433c4b49?auto=format&fit=crop&w=600&q=80',
                'status' => 'tersedia',
            ]
        );

        $kamar5 = Kamar::updateOrCreate(
            ['kost_id' => $kost2->id, 'nomor_kamar' => 'B-02'],
            [
                'tipe' => 'Tipe B AC',
                'harga_bulanan' => 700000,
                'ukuran' => '3.5 x 3.5 m',
                'fasilitas' => 'AC, Kamar Mandi Dalam, Springbed Single, Meja Belajar, Lemari 2 Pintu',
                'foto' => 'https://images.unsplash.com/photo-1560448204-e02f11c3d0e2?auto=format&fit=crop&w=600&q=80',
                'status' => 'tersedia',
            ]
        );

        // Unit Kamar - Kost The Maliques II Tipe A Riau (mulai Rp 650.000)
        $kamar6 = Kamar::updateOrCreate(
            ['kost_id' => $kost3->id, 'nomor_kamar' => 'II-A1'],
            [
                'tipe' => 'Tipe A AC Superior',
                'harga_bulanan' => 650000,
                'ukuran' => '3.5 x 4 m',
                'fasilitas' => 'AC, Kamar Mandi Dalam, Springbed Queen, Meja Belajar Kayu, Wi-Fi',
                'foto' => 'https://images.unsplash.com/photo-1522708323590-d24dbb6b0267?auto=format&fit=crop&w=600&q=80',
                'status' => 'tersedia',
            ]
        );

        $kamar7 = Kamar::updateOrCreate(
            ['kost_id' => $kost3->id, 'nomor_kamar' => 'II-A2'],
            [
                'tipe' => 'Tipe A AC Deluxe Balkon',
                'harga_bulanan' => 850000,
                'ukuran' => '4 x 4 m',
                'fasilitas' => 'AC, Kamar Mandi Dalam Water Heater, Balkon Pribadi, Kasur Queen Size',
                'foto' => 'https://images.unsplash.com/photo-1513694203232-719a280e022f?auto=format&fit=crop&w=600&q=80',
                'status' => 'tersedia',
            ]
        );

        // Unit Kamar - Kost Malik Pramuka Tipe B Riau (mulai Rp 450.000)
        $kamar8 = Kamar::updateOrCreate(
            ['kost_id' => $kost4->id, 'nomor_kamar' => 'P-01'],
            [
                'tipe' => 'Tipe B Standard Putra',
                'harga_bulanan' => 450000,
                'ukuran' => '3 x 3 m',
                'fasilitas' => 'Kipas Angin, Kamar Mandi Dalam, Kasur, Lemari Pakaian, Meja',
                'foto' => 'https://images.unsplash.com/photo-1540518614846-7ede433c4b49?auto=format&fit=crop&w=600&q=80',
                'status' => 'tersedia',
            ]
        );

        $kamar9 = Kamar::updateOrCreate(
            ['kost_id' => $kost4->id, 'nomor_kamar' => 'P-02'],
            [
                'tipe' => 'Tipe B AC Putra',
                'harga_bulanan' => 600000,
                'ukuran' => '3.5 x 3.5 m',
                'fasilitas' => 'AC, Kamar Mandi Dalam, Springbed Single, Meja Belajar',
                'foto' => 'https://images.unsplash.com/photo-1560448204-e02f11c3d0e2?auto=format&fit=crop&w=600&q=80',
                'status' => 'tersedia',
            ]
        );

        // Unit Kamar - Kost Griya Berkat Yakin (mulai Rp 400.000)
        $kamar10 = Kamar::updateOrCreate(
            ['kost_id' => $kost5->id, 'nomor_kamar' => 'G-01'],
            [
                'tipe' => 'Standard Putri',
                'harga_bulanan' => 400000,
                'ukuran' => '3 x 3 m',
                'fasilitas' => 'Kamar Mandi Dalam, Kasur Busa Inoac, Lemari Cermin, Meja Rias',
                'foto' => 'https://images.unsplash.com/photo-1502672260266-1c1ef2d93688?auto=format&fit=crop&w=600&q=80',
                'status' => 'tersedia',
            ]
        );

        $kamar11 = Kamar::updateOrCreate(
            ['kost_id' => $kost5->id, 'nomor_kamar' => 'G-02'],
            [
                'tipe' => 'Deluxe AC Putri',
                'harga_bulanan' => 600000,
                'ukuran' => '3.5 x 3.5 m',
                'fasilitas' => 'AC, Kamar Mandi Dalam, Kasur Springbed, Meja Belajar, Lemari 2 Pintu',
                'foto' => 'https://images.unsplash.com/photo-1555854877-bab0e564b8d5?auto=format&fit=crop&w=600&q=80',
                'status' => 'tersedia',
            ]
        );

        // Unit Kamar - Kost Nn Tipe Standar (mulai Rp 350.000)
        $kamar12 = Kamar::updateOrCreate(
            ['kost_id' => $kost6->id, 'nomor_kamar' => 'N-01'],
            [
                'tipe' => 'Standard Ekonomi',
                'harga_bulanan' => 350000,
                'ukuran' => '3 x 3 m',
                'fasilitas' => 'Kamar Mandi Luar, Kipas Angin, Kasur, Lemari Kayu, Meja',
                'foto' => 'https://images.unsplash.com/photo-1502672260266-1c1ef2d93688?auto=format&fit=crop&w=600&q=80',
                'status' => 'tersedia',
            ]
        );

        $kamar13 = Kamar::updateOrCreate(
            ['kost_id' => $kost6->id, 'nomor_kamar' => 'N-02'],
            [
                'tipe' => 'Standard AC',
                'harga_bulanan' => 500000,
                'ukuran' => '3 x 3.5 m',
                'fasilitas' => 'AC, Kamar Mandi Luar, Kasur Springbed Single, Meja Belajar',
                'foto' => 'https://images.unsplash.com/photo-1560448204-e02f11c3d0e2?auto=format&fit=crop&w=600&q=80',
                'status' => 'tersedia',
            ]
        );

        // 6. Data Contoh Sewa Aktif & Pembayaran (Anti Double Booking Demonstrasi)
        $sewaAktif = Sewa::updateOrCreate(
            ['kode_sewa' => 'SEWA-202611-001'],
            [
                'kamar_id' => $kamar1->id,
                'penyewa_id' => $penyewa1->id,
                'tanggal_mulai' => now()->startOfMonth(),
                'tanggal_selesai' => now()->startOfMonth()->addMonths(3)->subDay(),
                'durasi_bulan' => 3,
                'total_harga' => 650000 * 3,
                'status' => 'aktif',
                'catatan_pemilik' => 'Kunci kamar A-01 diserahkan pada tanggal check-in.',
            ]
        );

        Pembayaran::updateOrCreate(
            ['sewa_id' => $sewaAktif->id],
            [
                'kode_transaksi' => 'TRX-202611-9981',
                'jumlah' => 650000 * 3,
                'metode_pembayaran' => 'BRI Virtual Account',
                'bukti_transfer' => 'pembayaran/dummy_transfer_bri.jpg',
                'status' => 'lunas',
                'diverifikasi_oleh' => $pemilik1->id,
                'diverifikasi_pada' => now()->subDays(5),
                'catatan' => 'Pembayaran uang sewa 3 bulan telah lunas terverifikasi.',
            ]
        );
    }
}
