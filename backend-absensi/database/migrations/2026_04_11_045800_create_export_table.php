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
        Schema::create('exports', function (Blueprint $table) {
            $table->id();

            // Relasi ke absensi
            $table->foreignId('absensi_id')
            ->constrained()
            ->cascadeOnDelete();

            // Relasi ke user (guru yang export)
            $table->foreignId('user_id')
            ->constrained('users')
            ->cascadeOnDelete();

            // Nama file excel
            $table->string('file_name');

            // Path file di storage
            $table->string('file_path');

            // Waktu export
            $table->timestamp('exported_at')->useCurrent();

            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('exports');
    }
};