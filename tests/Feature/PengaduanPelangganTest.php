<?php

namespace Tests\Feature;

use App\Models\Pengaduan;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class PengaduanPelangganTest extends TestCase
{
    use RefreshDatabase;

    private function dataValid(array $ubah = []): array
    {
        return array_merge([
            'kategori' => 'bocor',
            'judul' => 'Pipa bocor di depan rumah',
            'deskripsi' => 'Pipa sebelum meteran bocor sejak tadi pagi dan airnya terus keluar.',
            'lokasi' => 'RT 01 Dusun I',
            'pernyataan' => '1',
        ], $ubah);
    }

    public function test_halaman_pelanggan_dapat_dibuka(): void
    {
        $user = User::factory()->create();
        Pengaduan::factory()->for($user, 'pelanggan')->create();

        $this->actingAs($user);
        foreach (['/pelanggan/dashboard', '/pelanggan/pengaduan', '/pelanggan/pengaduan/buat', '/pelanggan/profil'] as $url) {
            $this->get($url)->assertOk();
        }
    }

    public function test_pelanggan_mengirim_pengaduan_dengan_foto(): void
    {
        Storage::fake('uploads');
        $user = User::factory()->create();

        $res = $this->actingAs($user)->post('/pelanggan/pengaduan', $this->dataValid([
            'foto' => UploadedFile::fake()->image('bocor.jpg', 800, 600),
        ]));

        $p = Pengaduan::first();
        $res->assertRedirect(route('pelanggan.pengaduan.show', $p))->assertSessionHas('pengaduan_baru', $p->kode);

        $this->assertMatchesRegularExpression('/^ADU-\d{8}-001$/', $p->kode);
        $this->assertSame('menunggu', $p->status);
        $this->assertSame($user->id, $p->user_id);
        Storage::disk('uploads')->assertExists($p->foto);
        $this->assertStringContainsString('/uploads/pengaduan/', $p->foto_url);
        $this->get(route('pelanggan.pengaduan.show', $p))->assertSee('Perbesar')->assertSee($p->foto_url);
        $this->assertDatabaseHas('tanggapan', ['pengaduan_id' => $p->id, 'status' => 'menunggu', 'user_id' => null]);
    }

    public function test_kode_pengaduan_berurutan_per_hari(): void
    {
        $user = User::factory()->create();
        $this->actingAs($user)->post('/pelanggan/pengaduan', $this->dataValid());
        $this->actingAs($user)->post('/pelanggan/pengaduan', $this->dataValid());

        $this->assertStringEndsWith('-002', Pengaduan::latest('id')->first()->kode);
    }

    public function test_validasi_pengaduan(): void
    {
        $user = User::factory()->create();

        $this->actingAs($user)->post('/pelanggan/pengaduan', [
            'kategori' => 'tidak-ada',
            'judul' => '',
            'deskripsi' => 'pendek',
            'lokasi' => '',
            'foto' => UploadedFile::fake()->create('dokumen.pdf', 100, 'application/pdf'),
        ])->assertSessionHasErrors(['kategori', 'judul', 'deskripsi', 'lokasi', 'foto', 'pernyataan']);

        $this->assertDatabaseCount('pengaduan', 0);
    }

    public function test_foto_lebih_dari_2mb_ditolak(): void
    {
        $this->actingAs(User::factory()->create())
            ->post('/pelanggan/pengaduan', $this->dataValid(['foto' => UploadedFile::fake()->image('besar.jpg')->size(3000)]))
            ->assertSessionHasErrors('foto');
    }

    public function test_pelanggan_hanya_melihat_pengaduan_miliknya(): void
    {
        $saya = User::factory()->create();
        $milikSaya = Pengaduan::factory()->for($saya, 'pelanggan')->create(['judul' => 'Milik saya']);
        $milikOrangLain = Pengaduan::factory()->create(['judul' => 'Milik orang lain']);

        $this->actingAs($saya)->get('/pelanggan/pengaduan')
            ->assertSee('Milik saya')->assertDontSee('Milik orang lain');
        $this->actingAs($saya)->get(route('pelanggan.pengaduan.show', $milikSaya))->assertOk();
        $this->actingAs($saya)->get(route('pelanggan.pengaduan.show', $milikOrangLain))->assertNotFound();
    }

    public function test_cek_status_publik_dengan_kode(): void
    {
        $p = Pengaduan::factory()->create(['judul' => 'Air mati total']);
        $p->tanggapan()->create(['status' => 'menunggu', 'catatan' => 'Diterima.']);

        $this->get('/cek-status?kode='.strtolower($p->kode))->assertOk()->assertSee('Air mati total');
        $this->get('/cek-status?kode=ADU-00000000-999')->assertOk()->assertSee('tidak ditemukan');
    }
}
