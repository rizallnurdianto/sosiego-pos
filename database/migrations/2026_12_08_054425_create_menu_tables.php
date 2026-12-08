<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

// Menu, grup varian, dan opsi varian.
return new class extends Migration
{
    public function up(): void
    {
        Schema::create('categories', function (Blueprint $t) {
            $t->id();
            $t->string('slug', 60)->unique();
            $t->string('name', 100);
            $t->string('note', 150)->nullable();
            $t->integer('sort')->default(0);
        });

        Schema::create('menu_items', function (Blueprint $t) {
            $t->id();
            $t->foreignId('category_id')->constrained();
            $t->string('slug', 120)->unique();
            $t->string('name', 120);
            $t->string('description', 200)->nullable();
            $t->unsignedInteger('base_price');
            $t->string('image', 255)->nullable();
            $t->boolean('is_available')->default(true);
            $t->integer('sort')->default(0);
        });

        // type: single (pilih satu) | multi (boleh banyak)
        Schema::create('option_groups', function (Blueprint $t) {
            $t->id();
            $t->foreignId('item_id')->constrained('menu_items')->cascadeOnDelete();
            $t->string('name', 60);
            $t->enum('type', ['single', 'multi']);
            $t->boolean('required')->default(false);
            $t->integer('sort')->default(0);
        });

        Schema::create('options', function (Blueprint $t) {
            $t->id();
            $t->foreignId('group_id')->constrained('option_groups')->cascadeOnDelete();
            $t->string('name', 80);
            $t->integer('price_delta')->default(0);
            $t->boolean('is_available')->default(true);
            $t->integer('sort')->default(0);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('options');
        Schema::dropIfExists('option_groups');
        Schema::dropIfExists('menu_items');
        Schema::dropIfExists('categories');
    }
};
