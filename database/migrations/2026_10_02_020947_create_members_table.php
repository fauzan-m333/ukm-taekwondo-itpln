<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('members', function (Blueprint $table) {
            $table->id();

            $table->foreignId('membership_registration_id')
                ->nullable()
                ->unique()
                ->constrained('membership_registrations')
                ->nullOnDelete();

            $table->string('full_name');
            $table->string('nim')->unique();
            $table->string('email')->unique();
            $table->string('phone', 30)->nullable();
            $table->string('faculty_program')->nullable();

            $table->date('join_date')->nullable();

            $table->string('status', 20)
                ->default('active');

            $table->text('notes')->nullable();

            $table->timestamps();
            $table->softDeletes();

            $table->index(
                ['status', 'full_name'],
                'members_status_name_index'
            );
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('members');
    }
};