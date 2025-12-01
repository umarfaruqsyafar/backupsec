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
        Schema::create('second_gambar_patroli_securities', function (Blueprint $table) {
            $table->id();
        
            // Buat kolom foreign key-nya
            $table->unsignedBigInteger('second_patroli_security_id');
        
            // Tambahkan foreign key dengan nama pendek
            $table->foreign('second_patroli_security_id', 'fk_patroli_security')
                  ->references('id')
                  ->on('second_patroli_securities')
                  ->onDelete('cascade');
        
            $table->string('img')->nullable();
            $table->timestamps();
        });
        
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('second_gambar_patroli_securities');
    }
};
