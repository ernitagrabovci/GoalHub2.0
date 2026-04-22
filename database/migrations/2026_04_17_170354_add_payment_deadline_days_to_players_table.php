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
            // Days after period start when payment is due (e.g. 7 = pay within 7 days)
            $table->tinyInteger('payment_deadline_days')->unsigned()->default(7)->after('monthly_amount');
        });
    }

    public function down(): void
    {
        Schema::table('players', function (Blueprint $table) {
            $table->dropColumn('payment_deadline_days');
        });
    }
};
