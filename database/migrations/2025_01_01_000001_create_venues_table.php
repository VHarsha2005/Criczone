<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('venues', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->string('city')->nullable();
            $table->string('address')->nullable();
            $table->enum('ground_type', ['cricket_ground', 'box_cricket'])->default('cricket_ground');

            // Box cricket specific fields
            $table->string('arena_name')->nullable();
            $table->enum('indoor_outdoor', ['indoor', 'outdoor'])->nullable();
            $table->string('turf_type')->nullable();
            $table->unsignedInteger('max_players')->nullable();

            $table->unsignedInteger('capacity')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('venues');
    }
};
