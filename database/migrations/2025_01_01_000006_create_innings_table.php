<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('innings', function (Blueprint $table) {
            $table->id();
            $table->foreignId('match_id')->constrained('matches')->cascadeOnDelete();
            $table->unsignedTinyInteger('innings_number'); // 1 or 2
            $table->foreignId('batting_team_id')->constrained('teams')->cascadeOnDelete();
            $table->foreignId('bowling_team_id')->constrained('teams')->cascadeOnDelete();

            $table->unsignedInteger('total_runs')->default(0);
            $table->unsignedInteger('total_wickets')->default(0);
            $table->decimal('overs_completed', 5, 1)->default(0);
            $table->unsignedInteger('extras')->default(0);
            $table->unsignedInteger('wide_runs')->default(0);
            $table->unsignedInteger('no_ball_runs')->default(0);
            $table->unsignedInteger('bye_runs')->default(0);
            $table->unsignedInteger('leg_bye_runs')->default(0);

            // live scoring pointers
            $table->foreignId('striker_id')->nullable()->constrained('players')->nullOnDelete();
            $table->foreignId('non_striker_id')->nullable()->constrained('players')->nullOnDelete();
            $table->foreignId('current_bowler_id')->nullable()->constrained('players')->nullOnDelete();
            $table->unsignedInteger('current_partnership_runs')->default(0);
            $table->unsignedInteger('current_partnership_balls')->default(0);

            $table->boolean('is_completed')->default(false);
            $table->timestamps();

            $table->unique(['match_id', 'innings_number']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('innings');
    }
};
