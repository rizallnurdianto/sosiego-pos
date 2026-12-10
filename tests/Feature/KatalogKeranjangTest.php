<?php

namespace Tests\Feature;

use App\Models\MenuItem;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class KatalogKeranjangTest extends TestCase
{
    use RefreshDatabase; // database tes dikosongkan tiap tes

    protected function setUp(): void
    {
        parent::setUp();
        $this->seed(\Database\Seeders\MenuSeeder::class);
    }


    public function test_halaman_menu_tampil(): void
    {
        $this->get('/')->assertOk()->assertSee('Americano');
    }

    public function test_pencarian_menu(): void
    {
        $this->get('/?q=Kentang')->assertSee('Kentang Goreng')->assertDontSee('Americano');
    }

    public function test_filter_kategori(): void
    {
        $this->get('/?kategori=food')->assertSee('Nasi Kulit')->assertDontSee('Americano');
    }

    public function test_tambah_ke_keranjang(): void
    {
        $item = MenuItem::where('slug', 'kentang-goreng')->first();

        $this->post(route('cart.store', $item), ['qty' => 2])->assertRedirect(route('menu.index'));

        $this->get(route('cart.index'))->assertSee('Kentang Goreng')->assertSee('Rp 20.000');
    }

    public function test_varian_wajib_harus_dipilih(): void
    {
        $item = MenuItem::where('slug', 'americano')->first();

        $this->post(route('cart.store', $item), ['qty' => 1])->assertSessionHasErrors('cart');
    }
}
