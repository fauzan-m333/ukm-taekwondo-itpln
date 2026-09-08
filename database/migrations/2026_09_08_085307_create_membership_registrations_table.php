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
        Schema::create('membership_registrations', function (Blueprint $table) {
            $table->id();

            $table->string('full_name');

            // NIM sengaja TIDAK unique.
            // Mahasiswa dengan status rejected
            // diperbolehkan mendaftar ulang.
            $table->string('nim');

            $table->string('email');
            $table->string('phone', 30);

            $table->string('faculty_program')->nullable();
            $table->text('message')->nullable();

            // Nilai domain:
            // pending | approved | rejected
            $table->string('status', 20)->default('pending');

            // Catatan internal admin.
            // Tidak boleh tampil ke publik.
            $table->text('admin_note')->nullable();

            // Admin yang melakukan review.
            // Jika akun admin dihapus, histori registration tetap ada.
            $table->foreignId('reviewed_by')
                ->nullable()
                ->constrained('users')
                ->nullOnDelete();

            $table->dateTime('reviewed_at')->nullable();

            $table->timestamps();

            // Non-unique index untuk mempercepat
            // pencarian registration berdasarkan NIM.
            $table->index('nim');

            // Membantu filter admin berdasarkan status.
            $table->index('status');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('membership_registrations');
    }
};