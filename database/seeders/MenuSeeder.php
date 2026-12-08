<?php

namespace Database\Seeders;

use App\Models\Category;
use App\Models\MenuItem;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

class MenuSeeder extends Seeder
{
    public function run(): void
    {
        // Kalau menu sudah ada, jangan diisi dua kali
        if (MenuItem::exists()) {
            $this->command?->info('Menu sudah ada, seeder dilewati.');

            return;
        }

        // Kalau ada yang gagal di tengah, semua dibatalkan
        DB::transaction(function () {
            foreach ($this->menu() as $ci => $cat) {
                $category = Category::create([
                    'slug' => Str::slug($cat['name']),
                    'name' => $cat['name'],
                    'note' => $cat['note'] ?? null,
                    'sort' => $ci + 1,
                ]);

                foreach ($cat['items'] as $ii => $it) {
                    $item = $category->items()->create([
                        'slug' => Str::slug($it['name']),
                        'name' => $it['name'],
                        'description' => $it['description'] ?? null,
                        'base_price' => $it['price'],
                        'sort' => $ii,
                    ]);

                    foreach ($it['groups'] ?? [] as $gi => $g) {
                        $group = $item->optionGroups()->create([
                            'name' => $g['name'], 'type' => $g['type'], 'required' => $g['required'], 'sort' => $gi,
                        ]);
                        foreach ($g['options'] as $oi => [$name, $delta]) {
                            $group->options()->create(['name' => $name, 'price_delta' => $delta, 'sort' => $oi]);
                        }
                    }
                }
            }
        });
    }

    // fungsi menu() ditaruh di sini
        private function menu(): array
    {
        // Minuman dengan harga hot & cold
        $hotCold = fn (string $name, int $hot, int $cold) => [
            'name' => $name,
            'price' => $hot * 1000,
            'groups' => [['name' => 'Penyajian', 'type' => 'single', 'required' => true, 'options' => [
                ['Hot', 0],
                ['Cold', ($cold - $hot) * 1000],
            ]]],
        ];
        // Minuman yang hanya tersedia cold
        $cold = fn (string $name, int $price) => ['name' => $name, 'price' => $price * 1000, 'description' => 'Cold'];
        $plain = fn (string $name, int $price) => ['name' => $name, 'price' => $price * 1000];

        return [
            ['name' => 'Coffee', 'items' => [
                $hotCold('Americano', 9, 10),
                $cold('Gula Aren', 14),
                $cold('Vanilla', 16),
                $cold('Hazelnut', 16),
                $cold('Biscoff', 17),
                $cold('Butterscotch', 17),
                $cold('Salted Caramel', 17),
            ]],
            ['name' => 'Non-Coffee', 'items' => [
                $cold('Candy Latte', 16),
                $cold('Banana Latte', 16),
                $cold('Cheese Cake', 16),
                $cold('Cookies N Cream', 16),
                $cold('Matcha Latte', 17),
                $cold('Red Velvet', 17),
                $cold('Ube', 17),
                $cold('Choco Latte', 17),
            ]],
            ['name' => 'Refresher', 'items' => [
                $hotCold('Lime Tea', 11, 12),
                $hotCold('Peach Tea', 12, 13),
                $hotCold('Lemon Tea', 12, 13),
                $hotCold('Lychee Tea', 13, 14),
            ]],
            ['name' => 'Snack', 'items' => [
                ['name' => 'Indomie Goreng / Rebus', 'price' => 8000, 'groups' => [
                    ['name' => 'Sajian', 'type' => 'single', 'required' => true, 'options' => [['Goreng', 0], ['Rebus', 0]]],
                    ['name' => 'Tambahan', 'type' => 'multi', 'required' => false, 'options' => [['Telor', 3000]]],
                ]],
                $plain('Kentang Goreng', 10),
                $plain('Otak-Otak', 10),
                $plain('Mix Platter', 15),
            ]],
            ['name' => 'Food', 'items' => [
                $plain('Nasi Telor Dadar', 10),
                $plain('Nasi Telor Pontianak', 12),
                $plain('Nasi Ayam Baput', 12),
                $plain('Nasi Kornet', 15),
                $plain('Nasi Omelet', 15),
                $plain('Nasi Ayam Goreng Thailand', 15),
                $plain('Nasi Kulit', 20),
            ]],
            ['name' => 'Add On', 'items' => [
                $plain('Air Mineral', 2),
                $plain('Madu', 3),
                $plain('Espresso', 3),
            ]],
        ];
    }

}