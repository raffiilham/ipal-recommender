<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('wwtps', function (Blueprint $table) {
            $table->id();
            $table->string('wwtp_id')->index();
            $table->foreignId('teknologi_id')->constrained('teknologis')->onDelete('cascade');
            $table->float('bod_input');
            $table->float('cod_input');
            $table->float('tss_input');
            $table->float('ph')->nullable();
            $table->float('debit')->nullable();
            $table->float('bod_output')->nullable();
            $table->float('cod_output')->nullable();
            $table->float('tss_output')->nullable();
            $table->float('bod_reduction_pct')->nullable();
            $table->float('cod_reduction_pct')->nullable();
            $table->float('tss_reduction_pct')->nullable();
            $table->tinyInteger('rating')->unsigned();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('wwtps');
    }
};
