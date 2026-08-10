<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('bowling_scores', function (Blueprint $table) {
            $table->id();
            $table->foreignId('inning_id')->constrained('innings')->cascadeOnDelete();
            $table->foreignId('player_id')->constrained('players')->cascadeOnDelete();
            $table->decimal('overs_bowled', 4, 1)->default(0);
            $table->unsignedInteger('maidens')->default(0);
            $table->unsignedInteger('runs_conceded')->default(0);
            $table->unsignedInteger('wickets')->default(0);
            $table->unsignedInteger('wides')->default(0);
            $table->unsignedInteger('no_balls')->default(0);
            $table->timestamps();

            $table->unique(['inning_id', 'player_id']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('bowling_scores');
    }
};
