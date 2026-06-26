<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('similarity_matrices', function (Blueprint $table) {
            $table->id();
            $table->string('teknologi_a');
            $table->string('teknologi_b');
            $table->float('similarity_value');
            $table->timestamp('calculated_at')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('similarity_matrices');
    }
};
