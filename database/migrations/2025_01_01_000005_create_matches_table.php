<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('matches', function (Blueprint $table) {
            $table->id();
            $table->foreignId('tournament_id')->nullable()->constrained('tournaments')->nullOnDelete();
            $table->string('round_name')->nullable(); // e.g. League, Semi Final, Final
            $table->foreignId('team_a_id')->constrained('teams')->cascadeOnDelete();
            $table->foreignId('team_b_id')->constrained('teams')->cascadeOnDelete();
            $table->date('match_date');
            $table->time('match_time');
            $table->foreignId('venue_id')->constrained('venues')->cascadeOnDelete();

            // Overs
            $table->unsignedInteger('overs')->default(20);
            $table->boolean('is_custom_overs')->default(false);

            // Weather
            $table->enum('weather_condition', [
                'sunny', 'cloudy', 'rainy', 'thunderstorm', 'windy', 'foggy', 'partly_cloudy',
            ])->nullable();
            $table->decimal('temperature', 5, 1)->nullable();
            $table->unsignedTinyInteger('humidity')->nullable();
            $table->decimal('wind_speed', 5, 1)->nullable();

            // Toss
            $table->foreignId('toss_winner_team_id')->nullable()->constrained('teams')->nullOnDelete();
            $table->enum('toss_decision', ['bat', 'bowl'])->nullable();

            // Status
            $table->enum('status', [
                'scheduled', 'toss_completed', 'live', 'innings_break',
                'completed', 'abandoned', 'postponed',
            ])->default('scheduled');

            $table->foreignId('winner_team_id')->nullable()->constrained('teams')->nullOnDelete();
            $table->string('result_summary')->nullable();
            $table->unsignedInteger('current_innings')->default(1);

            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('matches');
    }
};
