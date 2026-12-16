<?php

namespace Tests\Feature;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class KasirAksesTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->seed(\Database\Seeders\MenuSeeder::class);
    }


    public function test_tanpa_login_diarahkan_ke_pin(): void
    {
        $this->get('/kasir/menu')->assertRedirect(route('kasir.login'));
    }

    public function test_pin_salah_ditolak(): void
    {
        $this->post('/kasir/login', ['pin' => '0000'])->assertSessionHas('error');
    }

    public function test_pin_benar_bisa_kelola_menu(): void
    {
        $this->post('/kasir/login', ['pin' => '1234'])->assertRedirect('/kasir');
        $this->get('/kasir/menu')->assertOk()->assertSee('Americano');
    }

    public function test_api_menu_butuh_login_dan_mengembalikan_json(): void
    {
        $this->get('/kasir/menu/api')->assertRedirect(route('kasir.login'));

        $this->post('/kasir/login', ['pin' => '1234']);
        $this->get('/kasir/menu/api')->assertOk()->assertJsonFragment(['name' => 'Americano']);
    }
}
