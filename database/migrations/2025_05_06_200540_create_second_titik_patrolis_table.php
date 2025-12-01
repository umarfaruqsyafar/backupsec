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
        Schema::create('second_titik_patrolis', function (Blueprint $table) {
            $table->id();
            $table->foreignId('second_area_wilayah_id')->constrained('second_area_wilayahs')->onDelete('cascade');
            $table->string('pos');
            $table->string('lokasi');
            $table->string('lat');
            $table->string('lng');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('second_titik_patrolis');
    }
};
