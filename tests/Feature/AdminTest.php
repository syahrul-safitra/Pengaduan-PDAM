<?php

namespace Tests\Feature;

use App\Models\Pengaduan;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class AdminTest extends TestCase
{
    use RefreshDatabase;

    private User $admin;

    protected function setUp(): void
    {
        parent::setUp();
        $this->admin = User::factory()->admin()->create();
    }

    public function test_halaman_admin_dapat_dibuka(): void
    {
        $p = Pengaduan::factory()->create();
        $pel = $p->pelanggan;

        $this->actingAs($this->admin);
        foreach (['/admin/dashboard', '/admin/pengaduan', route('admin.pengaduan.show', $p), '/admin/pelanggan',
            '/admin/pelanggan/create', route('admin.pelanggan.edit', $pel), '/admin/laporan', '/admin/laporan/cetak', '/admin/profil'] as $url) {
            $this->get($url)->assertOk();
        }
    }

    public function test_admin_memberi_tindak_lanjut(): void
    {
        $p = Pengaduan::factory()->create(['status' => 'menunggu']);

        $this->actingAs($this->admin)
            ->post(route('admin.pengaduan.tanggapan', $p), ['status' => 'diproses', 'catatan' => 'Tim akan datang besok.'])
            ->assertRedirect()->assertSessionHas('success');

        $this->assertSame('diproses', $p->fresh()->status);
        $this->assertDatabaseHas('tanggapan', ['pengaduan_id' => $p->id, 'user_id' => $this->admin->id, 'status' => 'diproses']);
    }

    public function test_tindak_lanjut_wajib_catatan_dan_status_valid(): void
    {
        $p = Pengaduan::factory()->create();

        $this->actingAs($this->admin)
            ->post(route('admin.pengaduan.tanggapan', $p), ['status' => 'asal', 'catatan' => ''])
            ->assertSessionHasErrors(['status', 'catatan']);
    }

    public function test_filter_data_pengaduan(): void
    {
        Pengaduan::factory()->create(['judul' => 'Pipa pecah', 'kategori' => 'bocor', 'status' => 'selesai']);
        Pengaduan::factory()->create(['judul' => 'Tagihan aneh', 'kategori' => 'tagihan', 'status' => 'menunggu']);

        $this->actingAs($this->admin)->get('/admin/pengaduan?status=selesai')
            ->assertSee('Pipa pecah')->assertDontSee('Tagihan aneh');
        $this->actingAs($this->admin)->get('/admin/pengaduan?q=tagihan')
            ->assertSee('Tagihan aneh')->assertDontSee('Pipa pecah');
    }

    public function test_admin_menghapus_pengaduan_beserta_foto(): void
    {
        Storage::fake('uploads');
        $path = UploadedFile::fake()->image('x.jpg')->store('pengaduan', 'uploads');
        $p = Pengaduan::factory()->create(['foto' => $path]);

        $this->actingAs($this->admin)->delete(route('admin.pengaduan.destroy', $p))->assertRedirect('/admin/pengaduan');

        $this->assertModelMissing($p);
        Storage::disk('uploads')->assertMissing($path);
    }

    public function test_admin_menambah_pelanggan_yang_bisa_login(): void
    {
        $this->actingAs($this->admin)->post('/admin/pelanggan', [
            'no_pelanggan' => 'pa-0100',
            'name' => 'Pelanggan Baru',
            'no_hp' => '0812-1111-2222',
            'alamat' => 'RT 03 Dusun II',
            'password' => 'rahasia123',
            'aktif' => '1',
        ])->assertRedirect('/admin/pelanggan');

        $u = User::where('no_pelanggan', 'PA-0100')->first();
        $this->assertNotNull($u);
        $this->assertTrue($u->isPelanggan());
        $this->assertTrue($u->is_active);

        auth()->logout();
        $this->post('/login', ['login' => 'PA-0100', 'password' => 'rahasia123'])->assertRedirect(route('pelanggan.dashboard'));
    }

    public function test_nomor_pelanggan_harus_unik(): void
    {
        User::factory()->create(['no_pelanggan' => 'PA-0001']);

        $this->actingAs($this->admin)->post('/admin/pelanggan', [
            'no_pelanggan' => 'PA-0001', 'name' => 'X', 'no_hp' => '08', 'alamat' => 'Y', 'password' => 'rahasia123',
        ])->assertSessionHasErrors('no_pelanggan');
    }

    public function test_edit_pelanggan_tanpa_mengubah_kata_sandi_dan_menonaktifkan(): void
    {
        $pel = User::factory()->create(['no_pelanggan' => 'PA-0002']);
        $hashLama = $pel->password;

        $this->actingAs($this->admin)->put(route('admin.pelanggan.update', $pel), [
            'no_pelanggan' => 'PA-0002', 'name' => 'Nama Baru', 'no_hp' => '0813', 'alamat' => 'Alamat baru',
            'password' => '', 'aktif' => '0',
        ])->assertRedirect('/admin/pelanggan');

        $pel->refresh();
        $this->assertSame('Nama Baru', $pel->name);
        $this->assertSame($hashLama, $pel->password);
        $this->assertFalse($pel->is_active);
    }

    public function test_admin_reset_kata_sandi_pelanggan(): void
    {
        $pel = User::factory()->create();

        $this->actingAs($this->admin)->put(route('admin.pelanggan.update', $pel), [
            'no_pelanggan' => $pel->no_pelanggan, 'name' => $pel->name, 'no_hp' => $pel->no_hp, 'alamat' => $pel->alamat,
            'password' => 'sandibaru1', 'aktif' => '1',
        ]);

        $this->assertTrue(Hash::check('sandibaru1', $pel->fresh()->password));
    }

    public function test_admin_menghapus_pelanggan(): void
    {
        $p = Pengaduan::factory()->create();

        $this->actingAs($this->admin)->delete(route('admin.pelanggan.destroy', $p->pelanggan))->assertRedirect('/admin/pelanggan');

        $this->assertModelMissing($p->pelanggan);
        $this->assertModelMissing($p);
    }

    public function test_admin_tidak_bisa_mengedit_akun_admin_lewat_menu_pelanggan(): void
    {
        $this->actingAs($this->admin)->get(route('admin.pelanggan.edit', $this->admin))->assertNotFound();
    }

    public function test_laporan_mengikuti_periode(): void
    {
        Pengaduan::factory()->create(['judul' => 'Laporan lama', 'created_at' => '2026-10-10 10:00:00']);
        Pengaduan::factory()->create(['judul' => 'Laporan baru', 'created_at' => now()]);

        $this->actingAs($this->admin)->get('/admin/laporan?dari=2026-10-01&sampai=2026-10-31')
            ->assertSee('Laporan lama')->assertDontSee('Laporan baru');
        $this->actingAs($this->admin)->get('/admin/laporan/cetak?dari=2026-10-01&sampai=2026-10-31')
            ->assertOk()->assertSee('Laporan Pengaduan Pelanggan')->assertSee('Laporan lama');
    }

    public function test_laporan_pdf_dapat_diunduh(): void
    {
        Pengaduan::factory()->create(['judul' => 'Pipa bocor besar', 'created_at' => '2026-10-10 10:00:00']);

        $this->actingAs($this->admin)->get('/admin/laporan/pdf?dari=2026-10-01&sampai=2026-10-31&unduh=1')
            ->assertOk()
            ->assertHeader('content-type', 'application/pdf')
            ->assertDownload('Laporan-Pengaduan-PDAM-2026-10-01-sd-2026-10-31.pdf');

        $this->actingAs($this->admin)->get('/admin/laporan/pdf')->assertOk()->assertHeader('content-type', 'application/pdf');
    }

    public function test_pelanggan_tidak_bisa_mengunduh_laporan_pdf(): void
    {
        $this->actingAs(User::factory()->create())->get('/admin/laporan/pdf')->assertForbidden();
    }

    public function test_laporan_menolak_rentang_tanggal_terbalik(): void
    {
        $this->actingAs($this->admin)->get('/admin/laporan?dari=2026-12-01&sampai=2026-11-01')->assertSessionHasErrors('sampai');
    }
}
