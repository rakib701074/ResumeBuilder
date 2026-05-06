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
        Schema::table('resumes', function (Blueprint $table) {
            $table->string('profile_photo')->nullable()->after('section_order');
            $table->string('primary_color', 20)->nullable()->after('profile_photo');
            $table->string('secondary_color', 20)->nullable()->after('primary_color');
            $table->string('font_family', 120)->nullable()->after('secondary_color');
            $table->unsignedSmallInteger('section_spacing')->nullable()->after('font_family');
            $table->decimal('line_spacing', 3, 1)->nullable()->after('section_spacing');
            $table->string('heading_style', 40)->nullable()->after('line_spacing');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('resumes', function (Blueprint $table) {
            $table->dropColumn([
                'profile_photo',
                'primary_color',
                'secondary_color',
                'font_family',
                'section_spacing',
                'line_spacing',
                'heading_style',
            ]);
        });
    }
};
