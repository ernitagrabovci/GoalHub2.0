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
        Schema::create('players', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained('users')->cascadeOnDelete();
            $table->foreignId('team_id')->constrained('teams')->cascadeOnDelete();
            $table->unsignedTinyInteger('jersey_number')->nullable();
            $table->enum('position', ['PO', 'MB', 'ML', 'SU'])->default('SU');
            $table->date('date_of_birth')->nullable();
            $table->string('nationality')->default('Kosovo');
            $table->date('contract_start')->nullable();
            $table->date('contract_end')->nullable();
            $table->string('ffk_license')->nullable();
            $table->enum('health_status', ['active', 'injured', 'rehabilitation', 'suspended'])->default('active');
            $table->timestamps();

            $table->index('team_id');
            $table->index('health_status');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('players');
    }
};
