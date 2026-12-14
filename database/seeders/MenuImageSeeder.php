<?php

namespace Database\Seeders;

use App\Models\MenuItem;
use Illuminate\Database\Seeder;

/**
 * Pasang foto ke menu: nama file = slug menu, mis. public/images/menu/americano.jpg.
 * Menu yang sudah punya foto (misalnya diisi kasir) tidak ditimpa.
 */
class MenuImageSeeder extends Seeder
{
    public function run(): void
    {
        foreach (MenuItem::whereNull('image')->get() as $item) {
            $path = "images/menu/{$item->slug}.jpg";

            if (file_exists(public_path($path))) {
                $item->update(['image' => $path]);
            }
        }
    }
}
