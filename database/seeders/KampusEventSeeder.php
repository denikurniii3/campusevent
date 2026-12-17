<?php

namespace Database\Seeders;

use App\Models\Event;
use App\Models\KategoriEvent;
use App\Models\Pembayaran;
use App\Models\Pendaftaran;
use App\Models\Tiket;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class KampusEventSeeder extends Seeder
{
    public function run(): void
    {
        $password = Hash::make('password');

        $users = [
            [
                'id' => 1,
                'nama' => 'Dr. Hendra Wijaya',
                'email' => 'admin@kampusevent.ac.id',
                'password' => $password,
                'nim' => 'STAFF-001',
                'no_hp' => '0812-3400-1100',
                'role' => 'admin',
            ],
            [
                'id' => 2,
                'nama' => 'Raka Pratama',
                'email' => 'raka.himsi@kampus.ac.id',
                'password' => $password,
                'nim' => '202353014',
                'no_hp' => '0856-4120-8891',
                'role' => 'panitia',
            ],
            [
                'id' => 3,
                'nama' => 'Nadia Kusuma',
                'email' => 'nadia.bem@kampus.ac.id',
                'password' => $password,
                'nim' => '202351042',
                'no_hp' => '0813-9022-4410',
                'role' => 'panitia',
            ],
            [
                'id' => 4,
                'nama' => 'Deni Kurniawan',
                'email' => 'deni.mhs@kampus.ac.id',
                'password' => $password,
                'nim' => '202453088',
                'no_hp' => '0857-2711-0092',
                'role' => 'peserta',
            ],
            [
                'id' => 5,
                'nama' => 'Siti Aisyah',
                'email' => 'aisyah.ti@kampus.ac.id',
                'password' => $password,
                'nim' => '202451019',
                'no_hp' => '0821-3890-5512',
                'role' => 'peserta',
            ],
        ];

        foreach ($users as $u) {
            User::create($u);
        }

        $categories = [
            [
                'id' => 1,
                'nama_kategori' => 'Seminar Nasional',
                'slug' => 'seminar-nasional',
                'deskripsi' => 'Kuliah umum, talkshow industri, dan forum akademik tingkat universitas.',
            ],
            [
                'id' => 2,
                'nama_kategori' => 'Workshop Teknis',
                'slug' => 'workshop-teknis',
                'deskripsi' => 'Pelatihan praktik pemrograman, UI/UX, serta penguasaan tools rekayasa web.',
            ],
            [
                'id' => 3,
                'nama_kategori' => 'Festival & Seni',
                'slug' => 'festival-seni',
                'deskripsi' => 'Pentas seni mahasiswa, konser akustik UKM, dan pameran karya kreatif.',
            ],
            [
                'id' => 4,
                'nama_kategori' => 'Kompetisi & Hackathon',
                'slug' => 'kompetisi-hackathon',
                'deskripsi' => 'Lomba inovasi perangkat lunak, desain produk, dan karya tulis ilmiah.',
            ],
        ];

        foreach ($categories as $c) {
            KategoriEvent::create($c);
        }

        $events = [
            [
                'id' => 1,
                'kategori_id' => 1,
                'user_id' => 2,
                'judul' => 'Forum Nasional AI & Rekayasa Web Modern 2026',
                'deskripsi' => 'Membahas arsitektur aplikasi web skala besar, integrasi kecerdasan buatan pada sistem informasi, serta peluang karier software engineer bagi mahasiswa Sistem Informasi.',
                'lokasi' => 'Auditorium Utama Gedung J',
                'tanggal_mulai' => '2026-12-19',
                'waktu_mulai' => '08:30 WIB',
                'poster_url' => '/images/event_ai_summit_1796958475131.jpg',
                'status' => 'published',
            ],
            [
                'id' => 2,
                'kategori_id' => 2,
                'user_id' => 2,
                'judul' => 'Bootcamp Full-Stack Laravel 11 & Eloquent ORM',
                'deskripsi' => 'Workshop intensif satu hari membangun sistem CRUD relasional, autentikasi multi-role, dan manajemen database MySQL menggunakan Laravel 11 dan Tailwind CSS.',
                'lokasi' => 'Lab Komputer Terpadu 02',
                'tanggal_mulai' => '2026-12-21',
                'waktu_mulai' => '09:00 WIB',
                'poster_url' => '/images/event_laravel_workshop_1796958476490.jpg',
                'status' => 'published',
            ],
            [
                'id' => 3,
                'kategori_id' => 3,
                'user_id' => 3,
                'judul' => 'Forum Fest: Malam Akustik & Ekspo UKM Kampus',
                'deskripsi' => 'Panggung apresiasi seni mahasiswa bersama 14 Unit Kegiatan Mahasiswa, bazar kuliner kreatif, dan penampilan band indie kampus di ruang terbuka.',
                'lokasi' => 'Lapangan Tengah Taman Kampus',
                'tanggal_mulai' => '2026-12-23',
                'waktu_mulai' => '16:30 WIB',
                'poster_url' => '/images/event_campus_festival_1796958475953.jpg',
                'status' => 'published',
            ],
            [
                'id' => 4,
                'kategori_id' => 4,
                'user_id' => 2,
                'judul' => 'Muria Innovation Hackathon 24 Jam',
                'deskripsi' => 'Kompetisi tim 3 mahasiswa merancang solusi digital untuk tata kelola kampus cerdas dan UMKM lokal dalam waktu 24 jam penuh bersama mentor industri.',
                'lokasi' => 'Gedung Innovation Center Lt. 3',
                'tanggal_mulai' => '2026-12-27',
                'waktu_mulai' => '08:00 WIB',
                'poster_url' => '/images/event_hackathon_arena_1796958476478.jpg',
                'status' => 'published',
            ],
            [
                'id' => 5,
                'kategori_id' => 2,
                'user_id' => 3,
                'judul' => 'Klinik Proposal PKM & Desain Sistem Informasi',
                'deskripsi' => 'Sesi pendampingan teknis penulisan proposal PKM-KC dan perancangan ERD yang tepat sasaran sebelum tenggat unggah nasional.',
                'lokasi' => 'Ruang Seminar Fakultas Teknik UMK',
                'tanggal_mulai' => '2026-12-30',
                'waktu_mulai' => '13:00 WIB',
                'poster_url' => '/images/event_laravel_workshop_1796958476490.jpg',
                'status' => 'draft',
            ],
            [
                'id' => 6,
                'kategori_id' => 1,
                'user_id' => 2,
                'judul' => 'Kuliah Umum Transformasi Digital & Smart Campus UMK',
                'deskripsi' => 'Forum akademik pembuka semester bersama praktisi IT nasional mengenai tata kelola data terpadu dan inovasi layanan mahasiswa di Universitas Muria Kudus.',
                'lokasi' => 'Auditorium Utama UMK',
                'tanggal_mulai' => '2026-11-20',
                'waktu_mulai' => '09:00 WIB',
                'poster_url' => '/images/event_ai_summit_1796958475131.jpg',
                'status' => 'selesai',
            ],
        ];

        foreach ($events as $e) {
            Event::create($e);
        }

        $tickets = [
            [
                'id' => 1,
                'event_id' => 1,
                'nama_tiket' => 'Reguler Mahasiswa',
                'harga' => 0,
                'kuota_awal' => 200,
                'kuota_tersedia' => 84,
                'benefit' => 'Kursi auditorium, E-Sertifikat SKPI, materi presentasi',
            ],
            [
                'id' => 2,
                'event_id' => 1,
                'nama_tiket' => 'VIP & Networking',
                'harga' => 45000,
                'kuota_awal' => 50,
                'kuota_tersedia' => 18,
                'benefit' => 'Baris depan, makan siang, sesi tanya jawab eksklusif pembicara',
            ],
            [
                'id' => 3,
                'event_id' => 2,
                'nama_tiket' => 'Early Bird Peserta',
                'harga' => 25000,
                'kuota_awal' => 40,
                'kuota_tersedia' => 11,
                'benefit' => 'Akses lab, starter repo Laravel, snack, sertifikat kompetensi',
            ],
            [
                'id' => 4,
                'event_id' => 2,
                'nama_tiket' => 'Umum / Non-Prodi',
                'harga' => 40000,
                'kuota_awal' => 20,
                'kuota_tersedia' => 9,
                'benefit' => 'Akses lab, modul PDF lengkap, sertifikat',
            ],
            [
                'id' => 5,
                'event_id' => 3,
                'nama_tiket' => 'Tiket Masuk Festival',
                'harga' => 15000,
                'kuota_awal' => 350,
                'kuota_tersedia' => 142,
                'benefit' => 'Gelang akses area panggung, voucher bazar Rp 5.000',
            ],
            [
                'id' => 6,
                'event_id' => 4,
                'nama_tiket' => 'Registrasi Tim (3 Orang)',
                'harga' => 75000,
                'kuota_awal' => 30,
                'kuota_tersedia' => 12,
                'benefit' => 'Meja kerja tim, konsumsi 24 jam, kaos peserta, mentoring',
            ],
            [
                'id' => 7,
                'event_id' => 5,
                'nama_tiket' => 'Peserta Pendampingan',
                'harga' => 0,
                'kuota_awal' => 60,
                'kuota_tersedia' => 60,
                'benefit' => 'Template proposal & review dosen pembimbing',
            ],
        ];

        foreach ($tickets as $t) {
            Tiket::create($t);
        }

        $registrations = [
            [
                'id' => 1,
                'user_id' => 4,
                'event_id' => 1,
                'tiket_id' => 2,
                'kode_tiket' => 'KMP-2612-8841',
                'nama_peserta' => 'Deni Kurniawan',
                'email_peserta' => 'deni.mhs@kampus.ac.id',
                'nim_peserta' => '202453088',
                'no_hp' => '0857-2711-0092',
                'status_pendaftaran' => 'confirmed',
                'tanggal_daftar' => '2026-12-08 10:15:00',
            ],
            [
                'id' => 2,
                'user_id' => 5,
                'event_id' => 2,
                'tiket_id' => 3,
                'kode_tiket' => 'KMP-2612-7720',
                'nama_peserta' => 'Siti Aisyah',
                'email_peserta' => 'aisyah.ti@kampus.ac.id',
                'nim_peserta' => '202451019',
                'no_hp' => '0821-3890-5512',
                'status_pendaftaran' => 'pending',
                'tanggal_daftar' => '2026-12-09 14:40:00',
            ],
            [
                'id' => 3,
                'user_id' => null,
                'event_id' => 1,
                'tiket_id' => 1,
                'kode_tiket' => 'KMP-2612-6104',
                'nama_peserta' => 'Bagas Saputra',
                'email_peserta' => 'bagas.si@kampus.ac.id',
                'nim_peserta' => '202353105',
                'no_hp' => '0819-0441-2231',
                'status_pendaftaran' => 'checked_in',
                'tanggal_daftar' => '2026-12-07 09:05:00',
            ],
            [
                'id' => 4,
                'user_id' => null,
                'event_id' => 3,
                'tiket_id' => 5,
                'kode_tiket' => 'KMP-2612-9012',
                'nama_peserta' => 'Clarissa Putri',
                'email_peserta' => 'clarissa.dkv@kampus.ac.id',
                'nim_peserta' => '202560021',
                'no_hp' => '0877-3120-7765',
                'status_pendaftaran' => 'pending',
                'tanggal_daftar' => '2026-12-10 11:22:00',
            ],
        ];

        foreach ($registrations as $r) {
            Pendaftaran::create($r);
        }

        $payments = [
            [
                'id' => 1,
                'pendaftaran_id' => 1,
                'metode_pembayaran' => 'QRIS Kampus',
                'jumlah_bayar' => 45000,
                'bukti_bayar' => 'qris_deni_8841.jpg',
                'status_bayar' => 'terverifikasi',
                'tanggal_bayar' => '2026-12-08 10:20:00',
                'catatan_admin' => 'Dana masuk ke rekening panitia HIMSI',
            ],
            [
                'id' => 2,
                'pendaftaran_id' => 2,
                'metode_pembayaran' => 'Transfer Bank',
                'jumlah_bayar' => 25000,
                'bukti_bayar' => 'tf_bri_aisyah_7720.jpg',
                'status_bayar' => 'menunggu',
                'tanggal_bayar' => '2026-12-09 14:45:00',
                'catatan_admin' => 'Menunggu pengecekan mutasi bendahara',
            ],
            [
                'id' => 3,
                'pendaftaran_id' => 3,
                'metode_pembayaran' => 'Gratis',
                'jumlah_bayar' => 0,
                'bukti_bayar' => 'AUTO-FREE-TICKET',
                'status_bayar' => 'terverifikasi',
                'tanggal_bayar' => '2026-12-07 09:05:00',
                'catatan_admin' => 'Tiket gratis terkonfirmasi otomatis',
            ],
            [
                'id' => 4,
                'pendaftaran_id' => 4,
                'metode_pembayaran' => 'QRIS Kampus',
                'jumlah_bayar' => 15000,
                'bukti_bayar' => 'qris_clarissa_9012.jpg',
                'status_bayar' => 'menunggu',
                'tanggal_bayar' => '2026-12-10 11:25:00',
                'catatan_admin' => 'Baru diunggah peserta',
            ],
        ];

        foreach ($payments as $p) {
            Pembayaran::create($p);
        }
    }
}
