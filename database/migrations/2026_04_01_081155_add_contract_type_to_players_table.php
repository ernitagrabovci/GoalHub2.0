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
            $table->enum('contract_type', ['anetare', 'kontraktual'])->default('anetare')->after('ffk_license');
            $table->decimal('monthly_amount', 8, 2)->nullable()->after('contract_type');
        });
    }

    public function down(): void
    {
        Schema::table('players', function (Blueprint $table) {
            $table->dropColumn(['contract_type', 'monthly_amount']);
        });
    }
};
