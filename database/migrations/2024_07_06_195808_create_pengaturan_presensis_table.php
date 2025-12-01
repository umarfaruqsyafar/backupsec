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
        Schema::create('pengaturan_presensis', function (Blueprint $table) {
            $table->id();
            $table->foreignId('id_wilayah');
            $table->string('regu');
            $table->string('start_masuk');
            $table->string('end_masuk');
            $table->string('start_pulang');
            $table->string('end_pulang');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('pengaturan_presensis');
    }
};
