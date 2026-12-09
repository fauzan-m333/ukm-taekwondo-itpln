<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('athletes', function (Blueprint $table): void {
            $table->index(
                ['status', 'name'],
                'athletes_status_name_index'
            );
        });

        Schema::table('schedules', function (Blueprint $table): void {
            $table->index(
                ['is_active', 'day_of_week', 'time_start'],
                'schedules_active_day_time_index'
            );
        });

        Schema::table('events', function (Blueprint $table): void {
            $table->index(
                'date_start',
                'events_date_start_index'
            );
        });

        Schema::table('achievements', function (Blueprint $table): void {
            $table->index(
                ['year', 'created_at'],
                'achievements_year_created_index'
            );
        });
    }

    public function down(): void
    {
        Schema::table('achievements', function (Blueprint $table): void {
            $table->dropIndex(
                'achievements_year_created_index'
            );
        });

        Schema::table('events', function (Blueprint $table): void {
            $table->dropIndex(
                'events_date_start_index'
            );
        });

        Schema::table('schedules', function (Blueprint $table): void {
            $table->dropIndex(
                'schedules_active_day_time_index'
            );
        });

        Schema::table('athletes', function (Blueprint $table): void {
            $table->dropIndex(
                'athletes_status_name_index'
            );
        });
    }
};