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
        Schema::create('athletes', function (Blueprint $table) {
            $table->id();

            $table->string('name');
            $table->string('slug')->unique();

            $table->string('photo')->nullable();
            $table->string('belt_level')->nullable();

            // Nilai domain:
            // L = Laki-laki
            // P = Perempuan
            $table->char('gender', 1)->nullable();

            $table->date('join_date')->nullable();

            // Nilai domain:
            // active | inactive | alumni
            $table->string('status', 20)->default('active');

            $table->text('bio')->nullable();

            $table->timestamps();
            $table->softDeletes();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('athletes');
    }
};