<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        // Foto upload kasir disimpan di database karena disk hosting tidak permanen
        Schema::create('menu_photos', function (Blueprint $table) {
            $table->id();
            $table->string('mime', 40);
            $table->mediumText('data'); // isi file dalam base64
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('menu_photos');
    }
};
