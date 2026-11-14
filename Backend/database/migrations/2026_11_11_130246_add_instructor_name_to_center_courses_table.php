<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (! Schema::hasColumn('center_courses', 'instructor_name')) {
            Schema::table('center_courses', function (Blueprint $table) {
                $table->string('instructor_name', 120)->nullable();
            });
        }
    }

    public function down(): void
    {
        Schema::table('center_courses', function (Blueprint $table) {
            $table->dropColumn('instructor_name');
        });
    }
};
