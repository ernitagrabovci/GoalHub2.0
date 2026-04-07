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
        Schema::table('clubs', function (Blueprint $table) {
            $table->string('abbreviation', 10)->nullable()->after('name');
            $table->string('city')->nullable()->after('address');
            $table->string('country')->default('Kosovë')->after('city');
            $table->string('website')->nullable()->after('email');
            $table->string('federation')->nullable()->after('founded_year');
            $table->string('category')->nullable()->after('federation');
            $table->string('license_number')->nullable()->after('category');
            $table->string('color_primary', 7)->default('#1a9e5c')->after('license_number');
            $table->string('color_secondary', 7)->default('#ffffff')->after('color_primary');
            $table->string('color_accent', 7)->default('#1a1a1a')->after('color_secondary');
            $table->string('facebook')->nullable()->after('color_accent');
            $table->string('instagram')->nullable()->after('facebook');
            $table->string('youtube')->nullable()->after('instagram');
            $table->string('twitter')->nullable()->after('youtube');
            $table->text('description')->nullable()->after('twitter');
        });
    }

    public function down(): void
    {
        Schema::table('clubs', function (Blueprint $table) {
            $table->dropColumn([
                'abbreviation', 'city', 'country', 'website', 'federation',
                'category', 'license_number', 'color_primary', 'color_secondary',
                'color_accent', 'facebook', 'instagram', 'youtube', 'twitter', 'description',
            ]);
        });
    }
};
