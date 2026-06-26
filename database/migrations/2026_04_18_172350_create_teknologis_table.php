<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('teknologis', function (Blueprint $table) {
            $table->id();
            $table->string('nama')->unique();
            $table->string('nama_singkat')->nullable();
            $table->enum('tingkat', ['Primer', 'Sekunder', 'Tersier'])->default('Sekunder');
            $table->enum('biaya_operasional', ['Rendah', 'Sedang', 'Tinggi'])->default('Sedang');
            $table->enum('kebutuhan_lahan', ['Kecil', 'Sedang', 'Besar'])->default('Sedang');
            $table->text('kelebihan')->nullable();
            $table->text('kekurangan')->nullable();
            $table->boolean('aktif')->default(true);
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('teknologis');
    }
};
