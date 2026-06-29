<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('drills', function (Blueprint $table) {
            $table->id();
            $table->foreignId('trainer_id')->constrained('users')->cascadeOnDelete();
            $table->string('title', 200);
            $table->string('description', 500)->nullable();
            $table->string('category', 100)->nullable();
            $table->smallInteger('duration_minutes')->nullable();
            $table->smallInteger('repetitions')->nullable();
            $table->longText('data')->nullable();
            $table->text('thumbnail')->nullable();
            $table->boolean('is_shared')->default(false);
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('drills');
    }
};
