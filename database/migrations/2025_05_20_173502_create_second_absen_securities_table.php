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
        Schema::create('second_absen_securities', function (Blueprint $table) {
            $table->id();
            $table->foreignId('second_user_id')->constrained('second_users')->onDelete('cascade');
            $table->string('shift')->nullable();
            $table->string('jam_masuk')->nullable();
            $table->string('ket_masuk')->nullable();
            $table->string('lokasi_masuk')->nullable();
            $table->string('ket_lokasi_masuk')->nullable();
            $table->string('lat_masuk')->nullable();
            $table->string('lng_masuk')->nullable();
            $table->string('img_masuk')->nullable();
            $table->string('jam_pulang')->nullable();
            $table->string('ket_pulang')->nullable();
            $table->string('lokasi_pulang')->nullable();
            $table->string('ket_lokasi_pulang')->nullable();
            $table->string('lat_pulang')->nullable();
            $table->string('lng_pulang')->nullable();
            $table->string('img_pulang')->nullable();
            $table->string('ket_absen')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('second_absen_securities');
    }
};
