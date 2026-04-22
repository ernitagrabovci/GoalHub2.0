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
        Schema::table('membership_fees', function (Blueprint $table) {
            // End date of the payment period (e.g. period: Feb 13 → Mar 13)
            $table->date('period_end')->nullable()->after('month');
        });
    }

    public function down(): void
    {
        Schema::table('membership_fees', function (Blueprint $table) {
            $table->dropColumn('period_end');
        });
    }
};
