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
        Schema::table('players', function (Blueprint $table) {
            // anniversary = cikli nga data e fillimit (13 Feb→13 Mar)
            // calendar_month = gjithmonë nga 1 i muajit (1 Mar→31 Mar)
            $table->enum('billing_cycle', ['anniversary', 'calendar_month'])
                  ->default('anniversary')
                  ->after('payment_deadline_days');
        });
    }

    public function down(): void
    {
        Schema::table('players', function (Blueprint $table) {
            $table->dropColumn('billing_cycle');
        });
    }
};
