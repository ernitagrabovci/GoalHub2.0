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
        // Pastro vlerat ekzistuese që nuk janë JSON të vlefshëm
        \DB::table('training_fields')->update(['availability' => null]);

        Schema::table('training_fields', function (Blueprint $table) {
            $table->json('availability')->nullable()->change();
        });
    }

    public function down(): void
    {
        Schema::table('training_fields', function (Blueprint $table) {
            $table->string('availability', 255)->nullable()->change();
        });
    }
};
