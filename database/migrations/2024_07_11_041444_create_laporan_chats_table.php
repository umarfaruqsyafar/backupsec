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
        Schema::create('laporan_chats', function (Blueprint $table) {
            $table->id();
            $table->foreignId('id_laporan');
            $table->string('id_user')->nullable();
            $table->string('id_ops')->nullable();
            $table->text('pesan')->nullable();
            $table->string('file')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('laporan_chats');
    }
};
