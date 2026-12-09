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
        Schema::create('schedules', function (Blueprint $table) {
            $table->id();

            // Representasi hari:
            // 1 = Senin
            // 2 = Selasa
            // 3 = Rabu
            // 4 = Kamis
            // 5 = Jumat
            // 6 = Sabtu
            // 7 = Minggu
            $table->unsignedTinyInteger('day_of_week');

            $table->time('time_start');
            $table->time('time_end');

            $table->string('location');

            $table->text('notes')->nullable();

            $table->boolean('is_active')->default(true);

            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('schedules');
    }
};
