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
        Schema::create('second_nilai_laporans', function (Blueprint $table) {
            $table->id();
            $table->foreignId('second_laporan_mg_id')
                ->constrained('second_laporan_mgs')
                ->onDelete('cascade');
            $table->string('nilai')->nullable();
            $table->text('pesan')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('second_nilai_laporans');
    }
};
