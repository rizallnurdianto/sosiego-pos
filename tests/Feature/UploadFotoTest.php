<?php

namespace Tests\Feature;

use App\Models\Category;
use App\Models\MenuItem;
use Database\Seeders\MenuSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Tests\TestCase;

class UploadFotoTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->seed(MenuSeeder::class);
        $this->post('/kasir/login', ['pin' => '1234']);
    }

    public function test_foto_menu_bisa_diunggah(): void
    {
        // gambar PNG 1x1 piksel
        $png = base64_decode('iVBORw0KGgoAAAANSUhEUgAAAAEAAAABCAYAAAAfFcSJAAAADUlEQVR42mNk+M9QDwADhgGAWjR9awAAAABJRU5ErkJggg==');

        $this->post('/kasir/menu', [
            'category_id' => Category::firstOrFail()->id,
            'name' => 'Menu Uji Foto',
            'base_price' => 10000,
            'photo' => UploadedFile::fake()->createWithContent('foto.png', $png),
        ])->assertRedirect('/kasir/menu');

        $image = MenuItem::where('slug', 'menu-uji-foto')->firstOrFail()->image;

        $this->assertStringStartsWith('foto/', $image);
        $response = $this->get("/{$image}")->assertOk()->assertHeader('Content-Type', 'image/png');
        $this->assertSame($png, $response->getContent());

        // ganti foto lalu hapus menu: tidak boleh ada foto yatim di database
        $item = MenuItem::where('slug', 'menu-uji-foto')->firstOrFail();
        $this->put("/kasir/menu/{$item->slug}", [
            'category_id' => $item->category_id,
            'name' => $item->name,
            'base_price' => 10000,
            'photo' => UploadedFile::fake()->createWithContent('baru.png', $png),
        ])->assertRedirect('/kasir/menu');
        $this->assertDatabaseCount('menu_photos', 1);
        $this->get("/{$image}")->assertNotFound();

        $this->delete("/kasir/menu/{$item->slug}");
        $this->assertDatabaseCount('menu_photos', 0);
    }

    public function test_file_selain_gambar_ditolak(): void
    {
        $this->post('/kasir/menu', [
            'category_id' => Category::firstOrFail()->id,
            'name' => 'Menu Uji Salah',
            'base_price' => 10000,
            'photo' => UploadedFile::fake()->create('dokumen.pdf', 10, 'application/pdf'),
        ])->assertSessionHasErrors('photo');

        $this->assertDatabaseMissing('menu_items', ['slug' => 'menu-uji-salah']);
    }

    public function test_foto_lama_tetap_ada_dan_bisa_dihapus(): void
    {
        $item = MenuItem::firstOrFail();
        $item->update(['image' => 'images/menu/lama.jpg']);
        $data = ['category_id' => $item->category_id, 'name' => $item->name, 'base_price' => 1000];

        // simpan tanpa memilih foto: foto lama tidak boleh hilang
        $this->put("/kasir/menu/{$item->slug}", $data)->assertRedirect('/kasir/menu');
        $this->assertSame('images/menu/lama.jpg', $item->fresh()->image);

        // centang "Hapus foto"
        $this->put("/kasir/menu/{$item->slug}", $data + ['remove_photo' => '1']);
        $this->assertNull($item->fresh()->image);
    }
}