<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('batting_scores', function (Blueprint $table) {
            $table->id();
            $table->foreignId('inning_id')->constrained('innings')->cascadeOnDelete();
            $table->foreignId('player_id')->constrained('players')->cascadeOnDelete();
            $table->unsignedInteger('runs')->default(0);
            $table->unsignedInteger('balls_faced')->default(0);
            $table->unsignedInteger('fours')->default(0);
            $table->unsignedInteger('sixes')->default(0);
            $table->enum('how_out', [
                'not_out', 'bowled', 'caught', 'lbw', 'run_out', 'stumped', 'hit_wicket', 'retired',
            ])->default('not_out');
            $table->foreignId('bowler_id')->nullable()->constrained('players')->nullOnDelete();
            $table->foreignId('fielder_id')->nullable()->constrained('players')->nullOnDelete();
            $table->unsignedInteger('batting_position')->nullable();
            $table->timestamps();

            $table->unique(['inning_id', 'player_id']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('batting_scores');
    }
};
