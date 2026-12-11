<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class AutentikasiTest extends TestCase
{
    use RefreshDatabase;

    public function test_halaman_login_dapat_dibuka(): void
    {
        $this->get('/login')->assertOk()->assertSee('Masuk ke akun Anda');
    }

    public function test_pelanggan_login_dengan_nomor_pelanggan(): void
    {
        User::factory()->create(['no_pelanggan' => 'PA-0012']);

        $this->post('/login', ['login' => 'PA-0012', 'password' => 'password'])
            ->assertRedirect(route('pelanggan.dashboard'));
        $this->assertAuthenticated();
    }

    public function test_admin_login_dengan_email(): void
    {
        User::factory()->admin()->create(['email' => 'admin@pdam.test']);

        $this->post('/login', ['login' => 'admin@pdam.test', 'password' => 'password'])
            ->assertRedirect(route('admin.dashboard'));
    }

    public function test_login_gagal_jika_kata_sandi_salah(): void
    {
        User::factory()->create(['no_pelanggan' => 'PA-0012']);

        $this->from('/login')->post('/login', ['login' => 'PA-0012', 'password' => 'salah123'])
            ->assertRedirect('/login')
            ->assertSessionHasErrors('login');
        $this->assertGuest();
    }

    public function test_akun_nonaktif_tidak_bisa_login(): void
    {
        User::factory()->nonaktif()->create(['no_pelanggan' => 'PA-0079']);

        $this->post('/login', ['login' => 'PA-0079', 'password' => 'password'])
            ->assertSessionHasErrors('login');
        $this->assertGuest();
    }

    public function test_tamu_diarahkan_ke_login(): void
    {
        $this->get('/pelanggan/dashboard')->assertRedirect('/login');
        $this->get('/admin/dashboard')->assertRedirect('/login');
    }

    public function test_pelanggan_tidak_bisa_membuka_halaman_admin(): void
    {
        $this->actingAs(User::factory()->create())->get('/admin/dashboard')->assertForbidden();
    }

    public function test_admin_tidak_bisa_membuka_halaman_pelanggan(): void
    {
        $this->actingAs(User::factory()->admin()->create())->get('/pelanggan/dashboard')->assertForbidden();
    }

    public function test_logout(): void
    {
        $this->actingAs(User::factory()->create())->post('/logout')->assertRedirect('/login');
        $this->assertGuest();
    }
}
