<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('balls', function (Blueprint $table) {
            $table->id();
            $table->foreignId('inning_id')->constrained('innings')->cascadeOnDelete();
            $table->unsignedInteger('over_number');
            $table->unsignedTinyInteger('ball_number'); // 1-6 (legal balls)
            $table->foreignId('batsman_id')->constrained('players')->cascadeOnDelete();
            $table->foreignId('bowler_id')->constrained('players')->cascadeOnDelete();
            $table->unsignedInteger('runs')->default(0);
            $table->enum('extra_type', ['none', 'wide', 'no_ball', 'bye', 'leg_bye'])->default('none');
            $table->unsignedInteger('extra_runs')->default(0);
            $table->boolean('is_wicket')->default(false);
            $table->enum('wicket_type', [
                'bowled', 'caught', 'lbw', 'run_out', 'stumped', 'hit_wicket', 'retired',
            ])->nullable();
            $table->string('commentary')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('balls');
    }
};
