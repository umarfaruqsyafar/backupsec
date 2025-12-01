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
        Schema::create('second_penempatan_personils', function (Blueprint $table) {
            $table->id();
            $table->foreignId('second_wilayah_id')->constrained('second_wilayahs')->onDelete('cascade');
            $table->foreignId('second_user_id')->constrained('second_users')->onDelete('cascade');
            $table->foreignId('second_role_id')->constrained('second_roles')->onDelete('cascade');
            $table->foreignId('second_regu_id')->constrained('second_regus')->onDelete('cascade');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('second_penempatan_personils');
    }
};
