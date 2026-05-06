<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('player_ratings', function (Blueprint $table) {
            $table->string('context_type')->default('general')->after('rated_at');
            $table->unsignedBigInteger('context_id')->nullable()->after('context_type');
        });
    }

    public function down(): void
    {
        Schema::table('player_ratings', function (Blueprint $table) {
            $table->dropColumn(['context_type', 'context_id']);
        });
    }
};
