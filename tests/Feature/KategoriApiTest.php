<?php

namespace Tests\Feature;

use Database\Seeders\MenuSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class KategoriApiTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->seed(MenuSeeder::class);
    }

    public function test_ambil_semua_kategori(): void
    {
        $this->getJson('/api/categories')->assertOk()->assertJsonCount(6, 'data')->assertJsonPath('data.0.name', 'Coffee');
    }

    public function test_ambil_satu_kategori(): void
    {
        $this->getJson('/api/categories/1')->assertOk()->assertJsonPath('data.name', 'Coffee')->assertJsonCount(7, 'data.items');
    }

    public function test_kategori_tidak_ada(): void
    {
        $this->getJson('/api/categories/999')->assertNotFound();
    }
}
