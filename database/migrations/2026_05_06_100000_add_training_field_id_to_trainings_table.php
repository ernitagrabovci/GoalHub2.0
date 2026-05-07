<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('trainings', function (Blueprint $table) {
            $table->unsignedBigInteger('training_field_id')->nullable()->after('field');
            $table->foreign('training_field_id')
                  ->references('id')->on('training_fields')
                  ->nullOnDelete();
        });
    }

    public function down(): void
    {
        Schema::table('trainings', function (Blueprint $table) {
            $table->dropForeign(['training_field_id']);
            $table->dropColumn('training_field_id');
        });
    }
};
