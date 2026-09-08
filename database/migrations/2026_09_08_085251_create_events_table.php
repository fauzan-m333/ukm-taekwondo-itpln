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
        Schema::create('events', function (Blueprint $table) {
            $table->id();

            $table->string('title');
            $table->string('slug')->unique();

            $table->text('description')->nullable();
            $table->string('banner_image')->nullable();
            $table->string('location')->nullable();

            // Status event tidak disimpan sebagai enum.
            // upcoming / ongoing / completed dihitung dari waktu.
            $table->dateTime('date_start');
            $table->dateTime('date_end');

            // Jika terisi, event dianggap dibatalkan.
            $table->dateTime('cancelled_at')->nullable();

            // Admin pembuat event.
            // Jika user dihapus, event tetap dipertahankan.
            $table->foreignId('created_by')
                ->nullable()
                ->constrained('users')
                ->nullOnDelete();

            $table->timestamps();
            $table->softDeletes();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('events');
    }
};