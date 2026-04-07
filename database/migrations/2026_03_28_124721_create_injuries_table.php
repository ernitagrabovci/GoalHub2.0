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
        Schema::create('injuries', function (Blueprint $table) {
            $table->id();
            $table->foreignId('player_id')->constrained('players')->cascadeOnDelete();
            $table->string('injury_type');
            $table->enum('occurred_during', ['training', 'match', 'other'])->default('training');
            $table->date('injury_date');
            $table->date('expected_return')->nullable();
            $table->enum('status', ['injured', 'rehabilitation', 'recovered'])->default('injured');
            $table->text('description')->nullable();
            $table->text('treatment')->nullable();
            $table->boolean('notify_admin')->default(true);
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('injuries');
    }
};
