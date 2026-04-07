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
            $table->decimal('discount', 8, 2)->default(0)->after('amount');
            $table->string('discount_note', 255)->nullable()->after('discount');
        });
    }

    public function down(): void
    {
        Schema::table('membership_fees', function (Blueprint $table) {
            $table->dropColumn(['discount', 'discount_note']);
        });
    }
};
