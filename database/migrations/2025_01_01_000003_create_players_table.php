<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('players', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->nullable()->constrained('users')->nullOnDelete();
            $table->foreignId('team_id')->nullable()->constrained('teams')->nullOnDelete();
            $table->string('photo')->nullable();
            $table->string('name');
            $table->unsignedTinyInteger('age')->nullable();
            $table->unsignedInteger('jersey_number')->nullable();
            $table->enum('role', ['batsman', 'bowler', 'all_rounder', 'wicket_keeper'])->default('batsman');
            $table->enum('batting_style', ['right_handed', 'left_handed'])->nullable();
            $table->enum('bowling_style', [
                'right_arm_fast', 'right_arm_medium', 'right_arm_off_spin', 'right_arm_leg_spin',
                'left_arm_fast', 'left_arm_medium', 'left_arm_orthodox', 'left_arm_chinaman', 'none',
            ])->nullable();

            // Aggregate career stats (kept in sync after each match)
            $table->unsignedInteger('total_matches')->default(0);
            $table->unsignedInteger('total_runs')->default(0);
            $table->unsignedInteger('total_balls_faced')->default(0);
            $table->unsignedInteger('total_fours')->default(0);
            $table->unsignedInteger('total_sixes')->default(0);
            $table->unsignedInteger('total_wickets')->default(0);
            $table->decimal('total_overs_bowled', 6, 1)->default(0);
            $table->unsignedInteger('total_runs_conceded')->default(0);

            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('players');
    }
};
