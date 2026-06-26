<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('riwayat_rekomendasis', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained('users')->onDelete('cascade');
            $table->float('bod_input');
            $table->float('cod_input');
            $table->float('tss_input');
            $table->float('ph')->nullable();
            $table->float('debit')->nullable();
            $table->json('hasil_rekomendasi');
            $table->string('rekomendasi_utama');
            $table->float('skor_utama')->nullable();
            $table->float('response_time_ms')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('riwayat_rekomendasis');
    }
};
