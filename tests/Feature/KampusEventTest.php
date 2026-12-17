<?php

namespace Tests\Feature;

use App\Models\Event;
use App\Models\KategoriEvent;
use App\Models\Pembayaran;
use App\Models\Pendaftaran;
use App\Models\Tiket;
use App\Models\User;
use Database\Seeders\KampusEventSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class KampusEventTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->seed(KampusEventSeeder::class);
    }

    public function test_portal_pages_render_published_events_and_filters(): void
    {
        $this->get('/')->assertOk()->assertSee('Forum Nasional AI');
        $this->get('/?kategori=workshop-teknis')->assertOk()->assertSee('Bootcamp Full-Stack Laravel 11');
        $this->get('/?q=Hackathon')->assertOk()->assertSee('Muria Innovation Hackathon');
        $this->get('/events/1')->assertOk()->assertSee('Reguler Mahasiswa');
        $this->get('/cek-tiket?kode=KMP-2612-8841')->assertOk()->assertSee('Deni Kurniawan');
    }

    public function test_free_and_paid_ticket_registration_and_quota_lock(): void
    {
        $freeTicket = Tiket::findOrFail(1);
        $initialFreeQuota = $freeTicket->kuota_tersedia;

        $resFree = $this->post('/pendaftaran', [
            'event_id' => 1,
            'tiket_id' => 1,
            'nama_peserta' => 'Budi Santoso',
            'email_peserta' => 'budi@kampus.ac.id',
            'nim_peserta' => '202453099',
            'no_hp' => '08123456789',
        ]);
        $resFree->assertRedirect();

        $this->assertEquals($initialFreeQuota - 1, $freeTicket->fresh()->kuota_tersedia);
        $regFree = Pendaftaran::where('email_peserta', 'budi@kampus.ac.id')->firstOrFail();
        $this->assertEquals('confirmed', $regFree->status_pendaftaran);
        $this->assertEquals('terverifikasi', $regFree->pembayaran->status_bayar);

        // Paid ticket
        $paidTicket = Tiket::findOrFail(2);
        $initialPaidQuota = $paidTicket->kuota_tersedia;

        $resPaid = $this->post('/pendaftaran', [
            'event_id' => 1,
            'tiket_id' => 2,
            'nama_peserta' => 'Ani Wijaya',
            'email_peserta' => 'ani@kampus.ac.id',
            'nim_peserta' => '202453100',
            'no_hp' => '08123456788',
            'metode_pembayaran' => 'QRIS Kampus',
            'bukti_bayar' => 'qris_ani.jpg',
        ]);
        $resPaid->assertRedirect();

        $this->assertEquals($initialPaidQuota - 1, $paidTicket->fresh()->kuota_tersedia);
        $regPaid = Pendaftaran::where('email_peserta', 'ani@kampus.ac.id')->firstOrFail();
        $this->assertEquals('pending', $regPaid->status_pendaftaran);
        $this->assertEquals('menunggu', $regPaid->pembayaran->status_bayar);

        // Sold out ticket cannot be registered
        $paidTicket->update(['kuota_tersedia' => 0]);
        $this->post('/pendaftaran', [
            'event_id' => 1,
            'tiket_id' => 2,
            'nama_peserta' => 'Candra',
            'email_peserta' => 'candra@kampus.ac.id',
            'nim_peserta' => '202453101',
            'no_hp' => '08123456787',
            'metode_pembayaran' => 'QRIS Kampus',
        ])->assertSessionHasErrors('tiket_id');
    }

    public function test_payment_verification_rejection_and_checkin(): void
    {
        // Payment #2 is 'menunggu' for pendaftaran #2 (tiket #3)
        $tiket = Tiket::findOrFail(3);
        $beforeQuota = $tiket->kuota_tersedia;

        // Reject payment #2 -> status cancelled + quota +1
        $this->patch('/admin/pembayaran/2/verify', [
            'status_bayar' => 'ditolak',
            'catatan_admin' => 'Bukti buram',
        ])->assertRedirect('/admin/pembayaran');

        $this->assertEquals('cancelled', Pendaftaran::findOrFail(2)->status_pendaftaran);
        $this->assertEquals($beforeQuota + 1, $tiket->fresh()->kuota_tersedia);

        // Verify payment #4 -> status confirmed, then check-in -> checked_in
        $this->patch('/admin/pembayaran/4/verify', [
            'status_bayar' => 'terverifikasi',
            'catatan_admin' => 'Valid',
        ])->assertRedirect('/admin/pembayaran');

        $this->assertEquals('confirmed', Pendaftaran::findOrFail(4)->status_pendaftaran);

        $this->patch('/admin/pendaftaran/4/check-in')->assertRedirect('/admin/pendaftaran');
        $this->assertEquals('checked_in', Pendaftaran::findOrFail(4)->status_pendaftaran);
    }

    public function test_all_six_admin_crud_resources_work(): void
    {
        $this->get('/admin')->assertOk();

        // 1. Kategori CRUD
        $this->get('/admin/kategori?q=Seminar')->assertOk()->assertSee('Seminar Nasional');
        $this->post('/admin/kategori', [
            'nama_kategori' => 'Kuliah Umum',
            'slug' => '',
            'deskripsi' => 'Deskripsi kuliah umum',
        ])->assertRedirect('/admin/kategori');
        $cat = KategoriEvent::where('slug', 'kuliah-umum')->firstOrFail();
        $this->put("/admin/kategori/{$cat->id}", [
            'nama_kategori' => 'Kuliah Umum Updated',
            'slug' => 'kuliah-umum-updated',
            'deskripsi' => 'Updated',
        ])->assertRedirect('/admin/kategori');
        $this->delete("/admin/kategori/{$cat->id}")->assertRedirect('/admin/kategori');

        // 2. Events CRUD
        $this->get('/admin/events?q=Laravel')->assertOk();
        $this->post('/admin/events', [
            'kategori_id' => 1,
            'user_id' => 2,
            'judul' => 'Event Uji Coba',
            'deskripsi' => 'Deskripsi event uji coba',
            'lokasi' => 'Aula',
            'tanggal_mulai' => '2026-12-28',
            'waktu_mulai' => '10:00 WIB',
            'poster_url' => '/images/event_ai_summit_1796958475131.jpg',
            'status' => 'published',
        ])->assertRedirect('/admin/events');
        $ev = Event::where('judul', 'Event Uji Coba')->firstOrFail();
        $this->put("/admin/events/{$ev->id}", [
            'kategori_id' => 1,
            'user_id' => 2,
            'judul' => 'Event Uji Coba Edited',
            'deskripsi' => 'Deskripsi',
            'lokasi' => 'Aula 2',
            'tanggal_mulai' => '2026-12-28',
            'waktu_mulai' => '10:00 WIB',
            'poster_url' => '/images/event_ai_summit_1796958475131.jpg',
            'status' => 'draft',
        ])->assertRedirect('/admin/events');

        // 3. Tiket CRUD
        $this->get('/admin/tiket?q=VIP')->assertOk();
        $this->post('/admin/tiket', [
            'event_id' => $ev->id,
            'nama_tiket' => 'Tiket Uji',
            'harga' => 10000,
            'kuota_awal' => 25,
            'benefit' => 'Sertifikat',
        ])->assertRedirect('/admin/tiket');
        $tkt = Tiket::where('nama_tiket', 'Tiket Uji')->firstOrFail();
        $this->put("/admin/tiket/{$tkt->id}", [
            'event_id' => $ev->id,
            'nama_tiket' => 'Tiket Uji Edited',
            'harga' => 15000,
            'kuota_awal' => 25,
            'kuota_tersedia' => 20,
            'benefit' => 'Sertifikat + Snack',
        ])->assertRedirect('/admin/tiket');
        $this->delete("/admin/tiket/{$tkt->id}")->assertRedirect('/admin/tiket');
        $this->delete("/admin/events/{$ev->id}")->assertRedirect('/admin/events');

        // 4. Pendaftaran CRUD
        $this->get('/admin/pendaftaran?q=Deni')->assertOk();
        $this->post('/admin/pendaftaran', [
            'event_id' => 1,
            'tiket_id' => 1,
            'nama_peserta' => 'Peserta Baru',
            'email_peserta' => 'baru@kampus.ac.id',
            'nim_peserta' => '202453999',
            'no_hp' => '08111111111',
            'status_pendaftaran' => 'confirmed',
        ])->assertRedirect('/admin/pendaftaran');
        $reg = Pendaftaran::where('nim_peserta', '202453999')->firstOrFail();
        $this->put("/admin/pendaftaran/{$reg->id}", [
            'event_id' => 1,
            'tiket_id' => 1,
            'nama_peserta' => 'Peserta Baru Edited',
            'email_peserta' => 'baru@kampus.ac.id',
            'nim_peserta' => '202453999',
            'no_hp' => '08111111111',
            'status_pendaftaran' => 'checked_in',
        ])->assertRedirect('/admin/pendaftaran');
        $this->delete("/admin/pendaftaran/{$reg->id}")->assertRedirect('/admin/pendaftaran');

        // 5. Pembayaran CRUD
        $this->get('/admin/pembayaran?q=QRIS')->assertOk();
        $this->post('/admin/pembayaran', [
            'pendaftaran_id' => 1,
            'metode_pembayaran' => 'Transfer Bank',
            'jumlah_bayar' => 45000,
            'bukti_bayar' => 'tf_test.jpg',
            'status_bayar' => 'menunggu',
            'catatan_admin' => 'Test',
        ])->assertRedirect('/admin/pembayaran');
        $pay = Pembayaran::where('bukti_bayar', 'tf_test.jpg')->firstOrFail();
        $this->put("/admin/pembayaran/{$pay->id}", [
            'pendaftaran_id' => 1,
            'metode_pembayaran' => 'QRIS Kampus',
            'jumlah_bayar' => 45000,
            'bukti_bayar' => 'tf_test_edited.jpg',
            'status_bayar' => 'terverifikasi',
            'catatan_admin' => 'OK',
        ])->assertRedirect('/admin/pembayaran');
        $this->delete("/admin/pembayaran/{$pay->id}")->assertRedirect('/admin/pembayaran');

        // 6. Users CRUD
        $this->get('/admin/users?q=Raka')->assertOk();
        $this->post('/admin/users', [
            'nama' => 'User Baru',
            'email' => 'userbaru@kampus.ac.id',
            'nim' => '202453888',
            'no_hp' => '08122222222',
            'role' => 'panitia',
        ])->assertRedirect('/admin/users');
        $usr = User::where('email', 'userbaru@kampus.ac.id')->firstOrFail();
        $this->put("/admin/users/{$usr->id}", [
            'nama' => 'User Baru Edited',
            'email' => 'userbaru@kampus.ac.id',
            'nim' => '202453888',
            'no_hp' => '08122222222',
            'role' => 'admin',
        ])->assertRedirect('/admin/users');
        $this->delete("/admin/users/{$usr->id}")->assertRedirect('/admin/users');
    }
}
