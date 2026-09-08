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
        Schema::create('organization_members', function (Blueprint $table) {
            $table->id();

            // Setiap anggota struktur organisasi wajib
            // terikat pada satu periode kepengurusan.
            //
            // Hard delete periode ditolak jika masih
            // memiliki anggota terkait.
            $table->foreignId('period_id')
                ->constrained('organization_periods')
                ->restrictOnDelete();

            $table->string('name');
            $table->string('position');

            $table->string('photo')->nullable();

            // Menentukan urutan tampil struktur organisasi.
            $table->unsignedInteger('sort_order')->default(0);

            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('organization_members');
    }
};