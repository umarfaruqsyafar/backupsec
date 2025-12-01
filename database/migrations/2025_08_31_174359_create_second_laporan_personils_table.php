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
        Schema::create('second_laporan_personils', function (Blueprint $table) {
            $table->id();
            $table->foreignId('second_user_id')->constrained('second_users')->onDelete('cascade');
            $table->foreignId('second_wilayah_id')->constrained('second_wilayahs')->onDelete('cascade');
            $table->foreignId('second_category_laporan_id')->constrained('second_category_laporans')->onDelete('cascade');
            $table->text('laporan')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('second_laporan_personils');
    }
};
