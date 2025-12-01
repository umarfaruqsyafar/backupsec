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
        Schema::create('second_wilayah_details', function (Blueprint $table) {
            $table->id();
            $table->foreignId('second_wilayah_id')->constrained('second_wilayahs')->onDelete('cascade');
            $table->string('awal_kontrak')->nullable();
            $table->string('akhir_kontrak')->nullable();
            $table->string('total_personil')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('second_wilayah_details');
    }
};
