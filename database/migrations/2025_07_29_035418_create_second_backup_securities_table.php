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
        Schema::create('second_backup_securities', function (Blueprint $table) {
            $table->id();

            // Yang hadir sebagai backup
            $table->foreignId('second_absen_security_id')
                ->constrained('second_absen_securities')
                ->onDelete('cascade');

            // Yang tidak hadir dan dibackup
            $table->foreignId('backup_for_absen_id')
                ->constrained('second_absen_securities')
                ->onDelete('cascade');

            $table->timestamps();
        });
    }



    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('second_backup_securities');
    }
};
