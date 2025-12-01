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
        Schema::create('second_pembagian_hos', function (Blueprint $table) {
            $table->id();
            $table->foreignId('second_user_id')->constrained('second_users')->onDelete('cascade');
            $table->foreignId('second_departemen_ho_id')->constrained('second_departemen_hos')->onDelete('cascade');
            $table->string('jabatan');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('second_pembagian_hos');
    }
};
