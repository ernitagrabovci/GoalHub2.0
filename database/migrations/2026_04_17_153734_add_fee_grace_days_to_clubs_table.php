<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    public function up(): void
    {
        // Add grace period setting to club
        Schema::table('clubs', function (Blueprint $table) {
            $table->unsignedTinyInteger('fee_grace_days')->default(10)->after('description');
        });

        // Merge delayed + critical → overdue (simpler statuses)
        DB::table('membership_fees')
            ->whereIn('status', ['delayed', 'critical'])
            ->update(['status' => 'overdue']);
    }

    public function down(): void
    {
        Schema::table('clubs', function (Blueprint $table) {
            $table->dropColumn('fee_grace_days');
        });

        DB::table('membership_fees')
            ->where('status', 'overdue')
            ->update(['status' => 'delayed']);
    }
};
