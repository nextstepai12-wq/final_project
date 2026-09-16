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
            // تفضيل الدرجة العلمية: بكالوريوس، دبلوم، أو غير محدد
            $table->string('preferred_degree_type')->nullable()->after('high_school_branch_id')
                  ->comment('تفضيل الطالب: bachelor, diploma, not_sure');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('student_profiles', function (Blueprint $table) {
            $table->dropColumn('preferred_degree_type');
        });
    }
};
