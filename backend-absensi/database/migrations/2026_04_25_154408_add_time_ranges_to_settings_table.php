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
        Schema::table('settings', function (Blueprint $table) {
            $table->time('start_masuk')->default('06:00:00');
            $table->time('end_masuk')->default('08:00:00');
            $table->time('start_pulang')->default('15:00:00');
            $table->time('end_pulang')->default('18:00:00');
        });
    }

    public function down(): void
    {
        Schema::table('settings', function (Blueprint $table) {
            $table->dropColumn(['start_masuk', 'end_masuk', 'start_pulang', 'end_pulang']);
        });
    }
};
