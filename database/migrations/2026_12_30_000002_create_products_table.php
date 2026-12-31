<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('products', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->nullable()->constrained()->nullOnDelete();
            $table->string('nama');
            $table->string('slug')->unique();
            $table->string('kategori', 50)->index();
            $table->unsignedInteger('harga');
            $table->unsignedInteger('stok')->default(0);
            $table->string('ikon', 16)->default('📦');
            $table->string('gambar')->nullable();
            $table->string('toko');
            $table->text('deskripsi');
            $table->boolean('is_featured')->default(false);
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('products');
    }
};
