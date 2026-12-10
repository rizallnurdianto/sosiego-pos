<?php

namespace Tests\Feature;

use App\Models\MenuItem;
use App\Models\Option;
use App\Models\Order;
use App\Models\Transaction;
use Database\Seeders\MenuSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

/** Alur utama: pembeli memesan, kasir membayar & memproses, POS, kelola menu, riwayat transaksi. */
class AlurPesananTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->seed(MenuSeeder::class);
    }

    private function item(string $slug): MenuItem
    {
        return MenuItem::where('slug', $slug)->firstOrFail();
    }

    private function option(string $itemSlug, string $name): Option
    {
        return $this->item($itemSlug)->optionGroups->flatMap->options->firstWhere('name', $name);
    }

    private function loginKasir(): void
    {
        $this->post('/kasir/login', ['pin' => '1234'])->assertRedirect('/kasir');
    }

    private function placeWebOrder(string $payment = 'tunai'): Order
    {
        $this->post('/keranjang/americano', ['option_ids' => ['g1' => $this->option('americano', 'Cold')->id], 'qty' => 2]);
        $this->post('/checkout', ['customer_name' => 'Budi', 'order_type' => 'dine_in', 'table_no' => '5', 'payment_method' => $payment]);

        return Order::latest('id')->firstOrFail();
    }

    public function test_tidak_ada_javascript_di_halaman(): void
    {
        foreach (['/', '/menu/indomie-goreng-rebus', '/keranjang', '/pesanan', '/kasir/login'] as $url) {
            $this->get($url)->assertOk()->assertDontSee('<script', false);
        }
        $this->loginKasir();
        foreach (['/kasir', '/kasir/pos', '/kasir/menu', '/kasir/menu/create', '/kasir/transaksi'] as $url) {
            $this->get($url)->assertOk()->assertDontSee('<script', false);
        }
    }

    public function test_halaman_pembeli_cari_dan_filter(): void
    {
        $this->get('/')->assertOk()->assertSee('Gula Aren')->assertSee('Rp 14.000');
        $this->get('/?q=americano')->assertSee('Americano')->assertDontSee('Gula Aren');
        $this->get('/?kategori=food')->assertSee('Nasi Kulit')->assertDontSee('Americano');
        $this->get('/menu/americano')->assertOk()->assertSee('Penyajian')->assertSee('+Rp 1.000');
        $this->get('/keranjang')->assertSee('Keranjang masih kosong');
        $this->get('/checkout')->assertRedirect('/keranjang');
        $this->get('/pesanan')->assertSee('Belum ada pesanan');
    }

    public function test_pembeli_memesan_dan_harga_dihitung_di_server(): void
    {
        $this->post('/keranjang/americano', ['option_ids' => ['g1' => $this->option('americano', 'Cold')->id], 'qty' => 2])
            ->assertRedirect('/')->assertSessionHas('success');
        $this->get('/keranjang')->assertSee('Americano')->assertSee('Cold')->assertSee('Rp 20.000');

        $this->post('/checkout', ['customer_name' => 'Budi', 'order_type' => 'dine_in', 'table_no' => '5', 'payment_method' => 'nontunai'])
            ->assertRedirect()->assertSessionHas('placed');

        $order = Order::firstOrFail();
        $this->assertSame(20000, $order->total);
        $this->assertSame('diterima', $order->status);
        $this->assertMatchesRegularExpression('/^SSG-\d{6}-001$/', $order->code);
        $this->assertSame('Cold', $order->items->first()->variant_summary);

        $this->get("/pesanan/{$order->code}")->assertOk()->assertSee($order->code)->assertSee('Scan QRIS');
        $this->withCookie('sg_orders', json_encode([$order->code]))->get('/pesanan')->assertSee($order->code);
        $this->get('/keranjang')->assertSee('Keranjang masih kosong');
    }

    public function test_varian_wajib_dan_menu_habis_ditolak(): void
    {
        $this->from('/menu/americano')->post('/keranjang/americano', ['qty' => 1])
            ->assertRedirect('/menu/americano')->assertSessionHasErrors(['cart' => 'Americano: pilih Penyajian']);

        $this->item('kentang-goreng')->update(['is_available' => false]);
        $this->post('/keranjang/kentang-goreng', ['qty' => 1])->assertSessionHasErrors(['cart' => 'Kentang Goreng sedang habis']);
    }

    public function test_kasir_wajib_login_dengan_pin(): void
    {
        $this->get('/kasir')->assertRedirect('/kasir/login');
        $this->post('/kasir/login', ['pin' => '0000'])->assertSessionHas('error', 'PIN salah.');
        $this->loginKasir();
        $this->get('/kasir')->assertOk()->assertSee('Belum ada pesanan baru');
    }

    public function test_sidebar_kasir_bisa_dibuka_dan_ditutup(): void
    {
        $this->loginKasir();
        $this->get('/kasir')->assertDontSee('sg-app is-collapsed', false)->assertSee('Tutup menu');

        $this->from('/kasir/pos')->post('/kasir/sidebar')->assertRedirect('/kasir/pos');
        $this->get('/kasir/transaksi')->assertSee('sg-app is-collapsed', false)->assertSee('Buka menu');

        $this->post('/kasir/sidebar');
        $this->get('/kasir/menu')->assertDontSee('sg-app is-collapsed', false);
    }

    public function test_kasir_menerima_bayar_dan_memproses_pesanan(): void
    {
        $order = $this->placeWebOrder();
        $this->loginKasir();
        $this->get('/kasir')->assertSee($order->code)->assertSee('Terima bayar')->assertSee('sg-tag-new', false);
        $this->get("/kasir/pesanan/{$order->code}/bayar")->assertOk()->assertSee('Uang pas');

        $this->post("/kasir/pesanan/{$order->code}/bayar", ['payment_method' => 'tunai', 'paid_amount' => 15000])
            ->assertSessionHasErrors(['paid_amount' => 'Uang yang diterima kurang dari total.']);

        // tombol nominal cepat Rp 50.000
        $this->post("/kasir/pesanan/{$order->code}/bayar", ['payment_method' => 'nontunai', 'quick_amount' => 50000])->assertRedirect();
        $transaction = Transaction::firstOrFail();
        $this->assertSame(['tunai', 50000, 30000], [$transaction->payment_method, $transaction->paid_amount, $transaction->change_amount]);
        $this->assertMatchesRegularExpression('/^TRX-\d{6}-001$/', $transaction->receipt_no);
        $this->get("/kasir/transaksi/{$transaction->id}")->assertOk()->assertSee('Kembali')->assertSee('Rp 30.000');

        $this->post("/kasir/pesanan/{$order->code}/bayar", ['payment_method' => 'nontunai'])
            ->assertSessionHasErrors(['payment' => 'Pesanan ini sudah dibayar.']);

        $this->patch("/kasir/pesanan/{$order->code}/status", ['status' => 'selesai'])->assertSessionHasErrors('status');
        $this->patch("/kasir/pesanan/{$order->code}/status", ['status' => 'diproses']);
        $this->patch("/kasir/pesanan/{$order->code}/status", ['status' => 'selesai']);
        $this->assertSame('selesai', $order->fresh()->status);
        $this->assertCount(3, $order->history);
    }

    public function test_pesanan_lunas_yang_dibatalkan_tidak_dihitung(): void
    {
        $order = $this->placeWebOrder('nontunai');
        $this->loginKasir();
        $this->post("/kasir/pesanan/{$order->code}/bayar", ['payment_method' => 'nontunai']);
        $this->patch("/kasir/pesanan/{$order->code}/status", ['status' => 'dibatalkan']);

        $this->assertNotNull(Transaction::firstOrFail()->voided_at);
        $this->get('/kasir/transaksi')->assertOk()->assertViewHas('summary', fn ($s) => $s['count'] === 0 && $s['total'] === 0);
    }

    public function test_penjualan_pos(): void
    {
        $this->loginKasir();
        $this->get('/kasir/pos/menu/lime-tea')->assertOk()->assertSee('Penyajian');
        $this->post('/kasir/pos/keranjang/lime-tea', ['option_ids' => ['g' => $this->option('lime-tea', 'Cold')->id], 'qty' => 1]);
        $this->post('/kasir/pos/keranjang/kentang-goreng', ['qty' => 1]);
        $this->get('/kasir/pos')->assertSee('Lime Tea')->assertSee('Rp 22.000')->assertSee('Lanjut ke pembayaran');
        $this->get('/kasir/pos/bayar')->assertOk()->assertSee('Ringkasan pesanan')->assertSee('Uang pas')->assertSee('Bayar Rp 22.000');

        $this->post('/kasir/pos/bayar', ['order_type' => 'takeaway', 'payment_method' => 'tunai', 'paid_amount' => 25000])
            ->assertRedirect()->assertSessionHas('success');

        $order = Order::firstOrFail();
        $this->assertSame(['kasir', 'diproses', 'lunas', 22000, 'Pelanggan'], [$order->source, $order->status, $order->payment_status, $order->total, $order->customer_name]);
        $this->assertSame(3000, $order->transaction->change_amount);
        $this->assertCount(2, $order->transaction->items);
        $this->get('/kasir/pos')->assertSee('Belum ada item');
        $this->get('/kasir/pos/bayar')->assertRedirect('/kasir/pos');
    }

    public function test_kelola_menu(): void
    {
        $this->loginKasir();
        $category = $this->item('kentang-goreng')->category_id;

        // grup kedua & opsi kosong (baris cadangan form) harus diabaikan
        $this->post('/kasir/menu', [
            'category_id' => $category, 'name' => 'Tahu Goreng', 'base_price' => 6000, 'is_available' => '1',
            'groups' => [
                ['name' => 'Level', 'type' => 'single', 'required' => '1', 'options' => [
                    ['name' => 'Biasa', 'price_delta' => 0, 'available' => '1'],
                    ['name' => 'Pedas', 'price_delta' => 1000, 'available' => '1'],
                    ['name' => '', 'price_delta' => 0, 'available' => '1'],
                ]],
                ['name' => '', 'type' => 'single', 'options' => [['name' => '', 'price_delta' => 0]]],
            ],
        ])->assertRedirect('/kasir/menu');

        $tahu = $this->item('tahu-goreng')->load('optionGroups.options');
        $this->assertCount(1, $tahu->optionGroups);
        $group = $tahu->optionGroups->first();
        $this->assertCount(2, $group->options);
        $biasa = $group->options->firstWhere('name', 'Biasa');

        // ubah: "Pedas" dikosongkan (= dihapus), "Biasa" tetap (id sama), opsi baru ditambah tanpa centang tersedia
        $this->put("/kasir/menu/{$tahu->slug}", [
            'category_id' => $category, 'name' => 'Tahu Goreng', 'base_price' => 7000,
            'groups' => [['id' => $group->id, 'name' => 'Level', 'type' => 'single', 'required' => '1', 'options' => [
                ['id' => $biasa->id, 'name' => 'Biasa', 'price_delta' => 0, 'available' => '1'],
                ['name' => '', 'price_delta' => 1000],
                ['name' => 'Super Pedas', 'price_delta' => 2000],
            ]]],
        ])->assertRedirect('/kasir/menu');

        $tahu->refresh()->load('optionGroups.options');
        $this->assertSame(7000, $tahu->base_price);
        $this->assertFalse($tahu->is_available);
        $this->assertSame(['Biasa', 'Super Pedas'], $tahu->optionGroups->first()->options->pluck('name')->all());
        $this->assertSame($biasa->id, $tahu->optionGroups->first()->options->first()->id);
        $this->assertFalse($tahu->optionGroups->first()->options->last()->is_available);

        // centang "hapus grup"
        $this->put("/kasir/menu/{$tahu->slug}", [
            'category_id' => $category, 'name' => 'Tahu Goreng', 'base_price' => 7000, 'is_available' => '1',
            'groups' => [['id' => $group->id, 'name' => 'Level', 'type' => 'single', 'remove' => '1', 'options' => [['name' => 'Biasa']]]],
        ]);
        $this->assertCount(0, $tahu->fresh()->optionGroups);

        // validasi: grup bernama tanpa opsi
        $this->post('/kasir/menu', ['category_id' => $category, 'name' => 'X', 'base_price' => 1, 'groups' => [['name' => 'G', 'type' => 'single', 'options' => []]]])
            ->assertSessionHasErrors('groups.0.options');

        $this->patch("/kasir/menu/{$tahu->slug}/ketersediaan");
        $this->assertFalse($tahu->fresh()->is_available);

        $this->delete("/kasir/menu/{$tahu->slug}")->assertRedirect('/kasir/menu');
        $this->assertNull(MenuItem::find($tahu->id));
        $this->get('/kasir/menu/indomie-goreng-rebus/edit')->assertOk()->assertSee('Rebus');
    }
}
