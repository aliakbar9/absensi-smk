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
        Schema::create('absensi_details', function (Blueprint $table) {
        $table->id();
        $table->foreignId('absensi_id')->constrained('absensis')->cascadeOnDelete();
        $table->foreignId('siswa_id')->constrained('siswa')->cascadeOnDelete();
        $table->enum('status', ['hadir', 'izin', 'sakit', 'alfa']);
        $table->text('keterangan')->nullable();
        $table->timestamps();
});
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('absensi_details');
    }
};
