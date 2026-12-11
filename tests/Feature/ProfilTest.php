<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Tests\TestCase;

class ProfilTest extends TestCase
{
    use RefreshDatabase;

    public function test_pelanggan_mengubah_nomor_hp_tetapi_tidak_bisa_mengubah_nama(): void
    {
        $u = User::factory()->create(['name' => 'Nama Asli']);

        $this->actingAs($u)->put('/pelanggan/profil', ['no_hp' => '0899-0000-1111', 'email' => 'baru@mail.com', 'name' => 'Diubah'])
            ->assertSessionHas('success');

        $u->refresh();
        $this->assertSame('0899-0000-1111', $u->no_hp);
        $this->assertSame('Nama Asli', $u->name);
    }

    public function test_ubah_kata_sandi_harus_dengan_sandi_lama_yang_benar(): void
    {
        $u = User::factory()->create();

        $this->actingAs($u)->put('/pelanggan/profil/password', [
            'current_password' => 'salah', 'password' => 'sandibaru1', 'password_confirmation' => 'sandibaru1',
        ])->assertSessionHasErrorsIn('password', 'current_password');

        $this->actingAs($u)->put('/pelanggan/profil/password', [
            'current_password' => 'password', 'password' => 'sandibaru1', 'password_confirmation' => 'sandibaru1',
        ])->assertSessionHas('success');

        $this->assertTrue(Hash::check('sandibaru1', $u->fresh()->password));
    }
}
