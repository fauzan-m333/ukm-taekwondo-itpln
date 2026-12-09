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
        Schema::create('achievements', function (Blueprint $table) {
            $table->id();

            // Nullable karena prestasi tipe team
            // tidak terikat pada satu atlet.
            $table->foreignId('athlete_id')
                ->nullable()
                ->constrained('athletes')
                ->onDelete('restrict');

            // Nilai domain:
            // individual | team
            $table->string('type', 20);

            $table->string('title');

            // Nilai domain:
            // internal | kampus | daerah | nasional | internasional
            $table->string('level', 30);

            $table->string('category')->nullable();

            $table->unsignedSmallInteger('year');

            $table->text('description')->nullable();
            $table->string('image')->nullable();

            $table->timestamps();
            $table->softDeletes();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('achievements');
    }
};