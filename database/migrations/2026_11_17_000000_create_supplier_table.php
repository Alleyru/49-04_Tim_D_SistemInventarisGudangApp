<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Create the supplier table used by the Supplier model and controller.
     */
    public function up(): void
    {
        Schema::create('supplier', function (Blueprint $table) {
            $table->id();
            $table->string('kode_supplier', 20)->unique();
            $table->string('nama_supplier', 100);
            $table->text('alamat');
            $table->string('legalitas', 50);
            $table->string('nomor_legalitas', 50)->nullable();
            $table->string('pic', 100);
            $table->string('jabatan', 100)->nullable();
            $table->string('telepon', 20);
            $table->string('email', 100);
            $table->timestamps();
        });
    }

    /**
     * Drop the supplier table.
     */
    public function down(): void
    {
        Schema::dropIfExists('supplier');
    }
};
