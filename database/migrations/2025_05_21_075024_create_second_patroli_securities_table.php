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
        Schema::create('second_patroli_securities', function (Blueprint $table) {
            $table->id();
            $table->foreignId('second_user_id')->constrained('second_users')->onDelete('cascade');
            $table->foreignId('second_titik_patroli_id')->constrained('second_titik_patrolis')->onDelete('cascade');
            $table->string('lat')->nullable();
            $table->string('lng')->nullable();
            $table->string('ket_lokasi')->nullable();
            $table->string('jam')->nullable();
            $table->string('status')->nullable();
            $table->string('situasi')->nullable();
            $table->string('ket_patroli')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('second_patroli_securities');
    }
};
