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
        Schema::table('tactical_scenes', function (Blueprint $table) {
            $table->text('ai_analysis')->nullable()->after('data');
        });
    }

    public function down(): void
    {
        Schema::table('tactical_scenes', function (Blueprint $table) {
            $table->dropColumn('ai_analysis');
        });
    }
};
