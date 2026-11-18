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
        Schema::create('zonasi_rak', function (Blueprint $table) {
            $table->id();
            $table->string('nomor_lorong');
            $table->string('kode_rak');
            $table->string('kapasitas_fisik');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('zonasi_raks');
    }
};
