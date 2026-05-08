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
        Schema::table('message_groups', function (Blueprint $table) {
            $table->dropForeign(['trainer_id']);
            $table->dropForeign(['team_id']);
            $table->unsignedBigInteger('trainer_id')->nullable()->change();
            $table->unsignedBigInteger('team_id')->nullable()->change();
            $table->foreign('trainer_id')->references('id')->on('users')->nullOnDelete();
            $table->foreign('team_id')->references('id')->on('teams')->nullOnDelete();
        });
    }

    public function down(): void
    {
        Schema::table('message_groups', function (Blueprint $table) {
            //
        });
    }
};
