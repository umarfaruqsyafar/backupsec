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
        Schema::create('second_lembur_securities', function (Blueprint $table) {
            $table->id();
            $table->foreignId('second_absen_security_id')->constrained('second_absen_securities')->onDelete('cascade');
            $table->string('status_lembur')->nullable();
            $table->string('ket')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('second_lembur_securities');
    }
};
