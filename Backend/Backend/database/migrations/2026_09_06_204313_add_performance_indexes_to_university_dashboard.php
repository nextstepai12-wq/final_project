<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        /*
         * Deanships
         * يستخدم في:
         * where university_id = ?
         * where university_id = ? and status = ?
         */
        Schema::table('deanships', function (Blueprint $table) {
            $table->index(
                ['university_id', 'status'],
                'deanships_university_id_status_index'
            );
        });

        /*
         * Majors
         * يستخدم في:
         * whereIn(deanship_id, ...)
         */
        Schema::table('majors', function (Blueprint $table) {
            $table->index(
                'deanship_id',
                'majors_deanship_id_index'
            );
        });

        /*
         * Recommendation Results
         * يستخدم في:
         * whereIn(major_id, ...)
         * + created_at
         *
         * الـ composite index يخدم الاستعلامات
         * التي تبحث بالـ major_id والتاريخ معًا.
         */
        Schema::table('recommendation_results', function (Blueprint $table) {
            $table->index(
                ['major_id', 'created_at'],
                'recommendation_results_major_id_created_at_index'
            );
        });

        /*
         * Student Profiles
         * يستخدم في:
         * current_university_id
         * student_type
         * created_at
         */
        Schema::table('student_profiles', function (Blueprint $table) {
            $table->index(
                ['current_university_id', 'student_type', 'created_at'],
                'student_profiles_university_type_created_at_index'
            );
        });
    }

    public function down(): void
    {
        Schema::table('deanships', function (Blueprint $table) {
            $table->dropIndex('deanships_university_id_status_index');
        });

        Schema::table('majors', function (Blueprint $table) {
            $table->dropIndex('majors_deanship_id_index');
        });

        Schema::table('recommendation_results', function (Blueprint $table) {
            $table->dropIndex(
                'recommendation_results_major_id_created_at_index'
            );
        });

        Schema::table('student_profiles', function (Blueprint $table) {
            $table->dropIndex(
                'student_profiles_university_type_created_at_index'
            );
        });
    }
};
