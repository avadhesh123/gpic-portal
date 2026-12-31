<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('schools', function (Blueprint $table) {
            $table->text('principal_name')->nullable();
            $table->text('principal_message')->nullable();
            $table->string('principal_photo')->nullable();
            $table->text('about')->nullable();
            $table->string('website')->nullable();
            $table->string('facebook')->nullable();
            $table->string('youtube')->nullable();
            $table->string('instagram')->nullable();
            $table->string('established_year')->nullable();
            $table->text('facilities')->nullable()->comment('JSON array of facilities');
            $table->boolean('landing_active')->default(true);
            $table->string('landing_theme')->default('default')->comment('default, blue, green, red');
        });
    }

    public function down(): void
    {
        Schema::table('schools', function (Blueprint $table) {
            $table->dropColumn([
                'principal_name', 'principal_message', 'principal_photo',
                'about', 'website', 'facebook', 'youtube', 'instagram',
                'established_year', 'facilities', 'landing_active', 'landing_theme',
            ]);
        });
    }
};
