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
        Schema::create('judulcustom2s', function (Blueprint $table) {
            $table->id();
            $table->string('judulawal');
            $table->string('judul_highlight')->nullable();
            $table->string('judul_akhir')->nullable();
            $table->string('highlight_warna')->default('#000000');
            $table->string('katasetelahjudul');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('judulcustom2s');
    }
};
