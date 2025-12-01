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
        Schema::create('aktifitas', function (Blueprint $table) {
            $table->id();
            $table->foreignId('id_wilayah');
            $table->foreignId('id_lapor');
            $table->foreignId('id_ubah')->nullable();
            $table->foreignId('id_selesai')->nullable();
            $table->string('aktifitas');
            $table->string('ket');
            $table->string('ket_ubah')->nullable();
            $table->string('ket_selesai')->nullable();
            $table->string('waktu_ubah')->nullable();
            $table->string('waktu_selesai')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('aktifitas');
    }
};
