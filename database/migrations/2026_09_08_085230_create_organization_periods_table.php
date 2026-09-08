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
        Schema::create('organization_periods', function (Blueprint $table) {
            $table->id();

            $table->string('period_name')->unique();

            $table->date('start_date');
            $table->date('end_date');

            // Business rule:
            // hanya satu periode boleh aktif pada satu waktu.
            // Enforcement dilakukan di application layer
            // menggunakan atomic lock + database transaction.
            $table->boolean('is_active')->default(false);

            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('organization_periods');
    }
};