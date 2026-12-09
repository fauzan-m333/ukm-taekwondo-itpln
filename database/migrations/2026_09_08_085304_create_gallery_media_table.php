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
        Schema::create('gallery_media', function (Blueprint $table) {
            $table->id();

            // Media tidak dapat berdiri tanpa album.
            // Jika album di-hard-delete, media terkait ikut dihapus.
            $table->foreignId('album_id')
                ->constrained('gallery_albums')
                ->cascadeOnDelete();

            // MVP menggunakan image.
            // Field tetap fleksibel untuk pengembangan media berikutnya.
            $table->string('type', 20)->default('image');

            $table->string('file_path');

            $table->text('caption')->nullable();

            // Mengatur urutan tampil gambar di dalam album.
            $table->unsignedInteger('sort_order')->default(0);

            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('gallery_media');
    }
};