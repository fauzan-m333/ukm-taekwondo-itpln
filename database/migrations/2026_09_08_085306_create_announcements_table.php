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
        Schema::create('announcements', function (Blueprint $table) {
            $table->id();

            $table->string('title');
            $table->string('slug')->unique();

            // MVP menggunakan plain text / escaped content.
            $table->text('content');

            $table->string('cover_image')->nullable();

            // Draft secara default.
            $table->boolean('is_published')->default(false);

            // Bisa null untuk draft.
            // Jika diisi masa depan, publikasi belum boleh
            // muncul sampai waktunya tercapai.
            $table->dateTime('published_at')->nullable();

            // Admin pembuat berita/pengumuman.
            // Jika user dihapus, konten tetap dipertahankan.
            $table->foreignId('created_by')
                ->nullable()
                ->constrained('users')
                ->nullOnDelete();

            $table->timestamps();
            $table->softDeletes();

            // Mendukung query publik:
            // is_published = true AND published_at <= now()
            $table->index(['is_published', 'published_at']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('announcements');
    }
};