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
        Schema::create('player_ratings', function (Blueprint $table) {
            $table->id();
            $table->foreignId('player_id')->constrained('players')->cascadeOnDelete();
            $table->foreignId('trainer_id')->constrained('users')->cascadeOnDelete();
            $table->decimal('technique', 4, 1);
            $table->decimal('physical', 4, 1);
            $table->decimal('tactics', 4, 1);
            $table->decimal('consistency', 4, 1);
            $table->decimal('teamwork', 4, 1);
            $table->decimal('average', 4, 2)->storedAs('(technique + physical + tactics + consistency + teamwork) / 5');
            $table->text('comment')->nullable();
            $table->date('rated_at');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('player_ratings');
    }
};
