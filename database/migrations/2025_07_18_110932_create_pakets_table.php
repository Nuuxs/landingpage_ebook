<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('pakets', function (Blueprint $table) {
    $table->id();
    $table->string('judul');        // Contoh: Free preview, Buy the book
    $table->string('subjudul');     // Contoh: Try it before you buy
    $table->integer('harga');       // Contoh: 0 atau 49
    $table->json('fitur')->nullable(); // Simpan sebagai array (nanti didecode)
    $table->string('label_tombol'); // Contoh: Buy the book, Free preview
    $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('pakets');
    }
};
