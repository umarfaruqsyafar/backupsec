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
        Schema::create('second_acc_patrolis', function (Blueprint $table) {
            $table->id(); 
            $table->foreignId('second_user_id')->constrained('second_users')->onDelete('cascade');
            $table->foreignId('second_patroli_security_id')->constrained('second_patroli_securities')->onDelete('cascade');
            $table->string('status')->nullable();
            $table->string('ket')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('second_acc_patrolis');
    }
};
