<?php

namespace Tests\Feature;

use App\Models\Category;
use Database\Seeders\MenuSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class KategoriTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->seed(MenuSeeder::class); // isi menu awal sebelum tiap tes
    }

    public function test_tanpa_login_tidak_bisa_membuka_kategori(): void
    {
        $this->get('/kasir/kategori')->assertRedirect(route('kasir.login'));
    }

    public function test_crud_kategori(): void
    {
        $this->post('/kasir/login', ['pin' => '1234']);

        $this->get('/kasir/kategori')->assertOk()->assertSee('Coffee');
        $this->get('/kasir/kategori/create')->assertOk();

        $this->post('/kasir/kategori', ['name' => 'Dessert', 'sort' => 9])->assertRedirect('/kasir/kategori');
        $category = Category::where('slug', 'dessert')->firstOrFail();

        $this->get("/kasir/kategori/{$category->id}/edit")->assertOk()->assertSee('Dessert');
        $this->put("/kasir/kategori/{$category->id}", ['name' => 'Pencuci Mulut', 'sort' => 9]);
        $this->assertDatabaseHas('categories', ['slug' => 'pencuci-mulut']);

        $this->delete("/kasir/kategori/{$category->id}");
        $this->assertDatabaseMissing('categories', ['id' => $category->id]);
    }

    public function test_nomor_urutan_tidak_kembar(): void
    {
        $this->post('/kasir/login', ['pin' => '1234']);

        $this->post('/kasir/kategori', ['name' => 'Dessert', 'sort' => 3]);

        $this->assertDatabaseHas('categories', ['slug' => 'dessert', 'sort' => 3]);
        $this->assertDatabaseHas('categories', ['slug' => 'refresher', 'sort' => 4]);
        $this->assertSame(range(1, 7), Category::orderBy('sort')->pluck('sort')->map(fn ($s) => (int) $s)->all());
    }

    public function test_validasi_dan_hapus_beserta_menu(): void
    {
        $this->post('/kasir/login', ['pin' => '1234']);

        $this->post('/kasir/kategori', ['name' => '', 'sort' => 1])->assertSessionHasErrors('name');

        $coffee = Category::where('slug', 'coffee')->firstOrFail();
        $this->delete("/kasir/kategori/{$coffee->id}")->assertSessionHas('success');
        $this->assertDatabaseMissing('categories', ['id' => $coffee->id]);
        $this->assertDatabaseMissing('menu_items', ['category_id' => $coffee->id]);
    }
}
