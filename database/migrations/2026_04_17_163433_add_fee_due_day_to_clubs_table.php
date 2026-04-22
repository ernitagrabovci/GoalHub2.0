<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('clubs', function (Blueprint $table) {
            // Day of month when fees are due (1-28). Default = 5th of each month.
            $table->tinyInteger('fee_due_day')->unsigned()->default(5)->after('fee_grace_days');
        });
    }

    public function down(): void
    {
        Schema::table('clubs', function (Blueprint $table) {
            $table->dropColumn('fee_due_day');
        });
    }
};
