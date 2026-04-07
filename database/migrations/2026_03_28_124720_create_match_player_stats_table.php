<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('match_player_stats', function (Blueprint $table) {
            $table->id();
            $table->foreignId('match_id')->constrained('matches')->cascadeOnDelete();
            $table->foreignId('player_id')->constrained('players')->cascadeOnDelete();
            $table->tinyInteger('goals')->default(0);
            $table->tinyInteger('assists')->default(0);
            $table->smallInteger('minutes_played')->nullable();
            $table->tinyInteger('yellow_cards')->default(0);
            $table->tinyInteger('red_cards')->default(0);
            $table->decimal('rating', 4, 1)->nullable();
            $table->timestamps();

            $table->unique(['match_id', 'player_id']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('match_player_stats');
    }
};
