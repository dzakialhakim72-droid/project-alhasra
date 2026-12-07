<?php

namespace Tests\Feature;

use Database\Seeders\MenuSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class MenuTest extends TestCase
{
    use RefreshDatabase;

    public function test_halaman_menu_menampilkan_data_seeder(): void
    {
        $this->seed(MenuSeeder::class);

        $this->get('/menu')
            ->assertStatus(200)
            ->assertSee('Bakso Keju')
            ->assertSee('Rp 17.000');
    }

    public function test_halaman_detail_menu(): void
    {
        $this->seed(MenuSeeder::class);

        $this->get('/menu/1')
            ->assertStatus(200)
            ->assertSee('Bakso Keju');
    }
}
