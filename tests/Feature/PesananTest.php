<?php

namespace Tests\Feature;

use App\Models\MenuItem;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class PesananTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->seed(\Database\Seeders\MenuSeeder::class);
    }


    public function test_checkout_membuat_pesanan(): void
    {
        $item = MenuItem::where('slug', 'kentang-goreng')->first();
        $this->post(route('cart.store', $item), ['qty' => 2]);

        $this->post(route('checkout.store'), [
            'customer_name' => 'Budi', 'order_type' => 'dine_in', 'table_no' => '5', 'payment_method' => 'tunai',
        ])->assertRedirect();

        $this->assertDatabaseHas('orders', ['customer_name' => 'Budi', 'total' => 20000]);
    }

    public function test_checkout_keranjang_kosong_ditolak(): void
    {
        $this->get(route('checkout.index'))->assertRedirect(route('cart.index'));
    }
}
