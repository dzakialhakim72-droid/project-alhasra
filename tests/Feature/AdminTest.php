<?php

namespace Tests\Feature;

use App\Models\Menu;
use App\Models\User;
use Database\Seeders\AdminSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class AdminTest extends TestCase
{
    use RefreshDatabase;

    private function loginAdmin(): void
    {
        $this->seed(AdminSeeder::class);

        $this->post('/login', [
            'email' => 'admin@alhasra.com',
            'password' => 'admin12345',
        ]);
    }

    public function test_halaman_admin_butuh_login(): void
    {
        $this->get('/admin')->assertRedirect('/login');
        $this->get('/admin/menu')->assertRedirect('/login');
    }

    public function test_password_admin_tersimpan_dalam_bentuk_hash(): void
    {
        $this->seed(AdminSeeder::class);

        $this->assertNotSame('admin12345', User::first()->password);
    }

    public function test_login_gagal_dengan_password_salah(): void
    {
        $this->seed(AdminSeeder::class);

        $this->post('/login', ['email' => 'admin@alhasra.com', 'password' => 'salah'])
            ->assertSessionHasErrors('email');
    }

    public function test_login_validasi_form_kosong(): void
    {
        $this->post('/login', [])->assertSessionHasErrors(['email', 'password']);
    }

    public function test_login_dashboard_dan_logout(): void
    {
        $this->loginAdmin();

        $this->get('/admin')->assertStatus(200)->assertSee('Dashboard');

        $this->post('/logout')->assertRedirect('/login');
        $this->get('/admin')->assertRedirect('/login');
    }

    public function test_validasi_form_menu(): void
    {
        $this->loginAdmin();

        $this->post('/admin/menu', [])->assertSessionHasErrors(['nama', 'kategori', 'harga', 'gambar', 'status']);
    }

    public function test_hapus_menu(): void
    {
        $this->loginAdmin();

        $menu = Menu::create([
            'nama' => 'Menu Uji',
            'kategori' => 'Bakso',
            'harga' => 10000,
            'gambar' => 'bakso-biasa.jpg',
            'status' => 'tersedia',
        ]);

        $this->delete('/admin/menu/' . $menu->id)->assertRedirect('/admin/menu');
        $this->assertDatabaseMissing('menus', ['id' => $menu->id]);
    }

    public function test_halaman_publik_artikel_dan_galeri(): void
    {
        $this->get('/artikel')->assertStatus(200);
        $this->get('/galeri')->assertStatus(200);
    }
}
