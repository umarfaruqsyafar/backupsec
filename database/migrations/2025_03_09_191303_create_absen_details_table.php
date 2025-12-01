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
        Schema::create('absen_details', function (Blueprint $table) {
            $table->id();
            $table->foreignId('id_absen');
            $table->string('id_backup')->nullable();
            $table->string('shift')->nullable();
            $table->string('status_jam_masuk')->nullable();
            $table->string('status_jarak_masuk')->nullable();
            $table->string('status_jam_pulang')->nullable();
            $table->string('status_jarak_pulang')->nullable();
            $table->string('status_absen')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('absen_details');
    }
};
