<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class RoleAccessTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();

        // Tampilan memakai @vite; di test aset belum perlu dibuild
        $this->withoutVite();
    }

    private function makeUser(string $role): User
    {
        $user = User::factory()->create();
        $user->forceFill(['role' => $role])->save();

        return $user;
    }

    public function test_tamu_diarahkan_ke_login_saat_membuka_admin(): void
    {
        $this->get('/admin')->assertRedirect(route('login'));
    }

    public function test_pelanggan_tidak_boleh_membuka_admin(): void
    {
        $this->actingAs($this->makeUser('pelanggan'))
            ->get('/admin')
            ->assertForbidden();
    }

    public function test_admin_bisa_membuka_dashboard(): void
    {
        $this->actingAs($this->makeUser('admin'))
            ->get('/admin')
            ->assertOk();
    }

    public function test_pelanggan_bisa_membuka_katalog(): void
    {
        $this->actingAs($this->makeUser('pelanggan'))
            ->get(route('catalog.index'))
            ->assertOk();
    }

    public function test_login_admin_menolak_akun_pelanggan(): void
    {
        $user = $this->makeUser('pelanggan');

        $this->post(route('admin.login.store'), [
            'email' => $user->email,
            'password' => 'password',
        ])->assertSessionHasErrors('login');

        $this->assertGuest();
    }

    public function test_login_pelanggan_diarahkan_ke_katalog(): void
    {
        $user = $this->makeUser('pelanggan');

        $this->post(route('login.store'), [
            'email' => $user->email,
            'password' => 'password',
        ])->assertRedirect(route('catalog.index'));
    }

    public function test_register_membuat_akun_pelanggan(): void
    {
        $this->post(route('register.store'), [
            'name' => 'Pelanggan Baru',
            'email' => 'baru@example.com',
            'password' => 'password123',
            'password_confirmation' => 'password123',
            'role' => 'admin', // harus diabaikan
        ])->assertRedirect(route('catalog.index'));

        $this->assertSame('pelanggan', User::where('email', 'baru@example.com')->value('role'));
    }
}
