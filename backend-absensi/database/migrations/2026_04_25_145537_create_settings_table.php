<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('settings', function (Blueprint $table) {
            $table->id();
            $table->string('nama_sekolah')->default('SMK Darun Najah');
            $table->string('latitude')->nullable();
            $table->string('longitude')->nullable();
            $table->integer('radius')->default(100); // dalam meter
            $table->timestamps();
        });

        // Insert default data
        \DB::table('settings')->insert([
            'nama_sekolah' => 'SMK Darun Najah',
            'latitude' => '-7.000000',
            'longitude' => '110.000000',
            'radius' => 100,
            'created_at' => now(),
            'updated_at' => now(),
        ]);
    }

    public function down(): void
    {
        Schema::dropIfExists('settings');
    }
};
