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
        Schema::create('second_pesans', function (Blueprint $table) {
            $table->id();

            $table->foreignId('second_laporan_mg_id')
                ->constrained('second_laporan_mgs')
                ->onDelete('cascade');

            // user wilayah
            $table->foreignId('mg_wilayah_id')
                ->nullable()    
                ->constrained('second_users')
                ->onDelete('cascade');

            // user HO
            $table->foreignId('staff_ho_id')
                ->nullable()    
                ->constrained('second_users')
                ->onDelete('cascade');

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
        Schema::dropIfExists('second_pesans');
    }
};
