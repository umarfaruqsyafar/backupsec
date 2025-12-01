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
        Schema::create('second_jam_absens', function (Blueprint $table) {
            $table->id();
            $table->foreignId('second_wilayah_id')->constrained('second_wilayahs')->onDelete('cascade');
            $table->string('shift');
            $table->string('jam_masuk');
            $table->string('start_jam_masuk');
            $table->string('end_jam_masuk');
            $table->string('jam_pulang');
            $table->string('start_jam_pulang');
            $table->string('end_jam_pulang');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('second_jam_absens');
    }
};
