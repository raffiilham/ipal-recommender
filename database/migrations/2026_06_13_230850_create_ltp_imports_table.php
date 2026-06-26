<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('ltp_imports', function (Blueprint $table) {
            $table->id();
            $table->string('original_name');
            $table->string('stored_path');
            $table->unsignedBigInteger('file_size')->default(0);
            $table->string('date_range')->nullable();
            $table->string('uploader')->nullable();
            $table->enum('status', ['ok', 'error'])->default('ok');
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('ltp_imports');
    }
};
