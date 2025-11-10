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
        Schema::create('custom1', function (Blueprint $table) {
            $table->id();
            $table->string('judul_awal');
            $table->string('judul_highlight');
            $table->string('judul_akhir')->nullable();
            $table->string('highlight_warna')->default('#000000');
            $table->string('katasetelahjudul');
            $table->string('animasikata1')->nullable();
            $table->string('animasikata2')->nullable();
            $table->string('animasikata3')->nullable();
            $table->string('gambar')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('custom1');
    }
};
