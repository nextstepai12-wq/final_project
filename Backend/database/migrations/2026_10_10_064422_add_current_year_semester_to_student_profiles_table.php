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
    Schema::table('student_profiles', function (Blueprint $table) {
        $table->unsignedTinyInteger('current_year')->nullable()->after('academic_level');
        $table->unsignedTinyInteger('current_semester')->nullable()->after('current_year');
    });
}

public function down(): void
{
    Schema::table('student_profiles', function (Blueprint $table) {
        $table->dropColumn(['current_year', 'current_semester']);
    });
}
 
};
