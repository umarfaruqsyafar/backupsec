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
        Schema::create('second_users', function (Blueprint $table) {
            $table->id();
            $table->string('nama');
            $table->string('panggilan')->nullable();
            $table->string('nik')->unique();
            $table->string('no_hp');
            $table->string('image')->nullable();
            $table->string('username')->unique();
            $table->string('password');
            $table->string('token_cookies')->nullable();
            $table->tinyInteger('status')->default(0);
            $table->timestamps();
        });
        
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('second_users');
    }
};
