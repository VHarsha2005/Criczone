<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('points_tables', function (Blueprint $table) {
            $table->id();
            $table->foreignId('tournament_id')->constrained('tournaments')->cascadeOnDelete();
            $table->foreignId('team_id')->constrained('teams')->cascadeOnDelete();
            $table->unsignedInteger('played')->default(0);
            $table->unsignedInteger('won')->default(0);
            $table->unsignedInteger('lost')->default(0);
            $table->unsignedInteger('tied')->default(0);
            $table->unsignedInteger('no_result')->default(0);
            $table->unsignedInteger('points')->default(0);
            $table->decimal('net_run_rate', 6, 3)->default(0);

            // running totals used to compute NRR
            $table->unsignedInteger('runs_scored')->default(0);
            $table->decimal('overs_faced', 8, 1)->default(0);
            $table->unsignedInteger('runs_conceded')->default(0);
            $table->decimal('overs_bowled', 8, 1)->default(0);

            $table->timestamps();
            $table->unique(['tournament_id', 'team_id']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('points_tables');
    }
};
