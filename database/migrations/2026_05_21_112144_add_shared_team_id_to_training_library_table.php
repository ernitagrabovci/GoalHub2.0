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
        Schema::table('training_library', function (Blueprint $table) {
            $table->foreignId('shared_team_id')->nullable()->after('is_shared')
                  ->constrained('teams')->nullOnDelete();
        });
    }

    public function down(): void
    {
        Schema::table('training_library', function (Blueprint $table) {
            $table->dropForeign(['shared_team_id']);
            $table->dropColumn('shared_team_id');
        });
    }
};
