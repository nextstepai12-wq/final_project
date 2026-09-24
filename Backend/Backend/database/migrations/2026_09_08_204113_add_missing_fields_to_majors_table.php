<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/**
 * ==============================================================================
 * إضافة الحقول الناقصة لجدول majors — نسخة آمنة لـ PostgreSQL
 * ==============================================================================
 * بتتأكد أولاً هل العمود موجود فعلاً قبل ما تحاول تضيفه، عشان تتفادى
 * خطأ "column already exists" لو المايجريشن انشغل جزئياً قبل هيك.
 */
return new class extends Migration
{
    public function up(): void
    {
        Schema::table('majors', function (Blueprint $table) {
            if (!Schema::hasColumn('majors', 'status')) {
                $table->string('status')->default('draft')->after('deanship_id');
            }

            if (!Schema::hasColumn('majors', 'degree')) {
                $table->string('degree')->nullable()->after('title');
            }

            if (!Schema::hasColumn('majors', 'duration_years')) {
                $table->unsignedTinyInteger('duration_years')->nullable()->after('degree');
            }

            if (!Schema::hasColumn('majors', 'track_ids')) {
                $table->jsonb('track_ids')->nullable()->after('duration_years');
            }

            if (!Schema::hasColumn('majors', 'admission_rate')) {
                $table->unsignedTinyInteger('admission_rate')->nullable()->after('track_ids');
            }

            if (!Schema::hasColumn('majors', 'goals')) {
                $table->text('goals')->nullable()->after('description');
            }

            if (!Schema::hasColumn('majors', 'qualifications')) {
                $table->text('qualifications')->nullable()->after('goals');
            }

            if (!Schema::hasColumn('majors', 'skills')) {
                $table->jsonb('skills')->nullable()->after('qualifications');
            }

            if (!Schema::hasColumn('majors', 'target_skills')) {
                $table->jsonb('target_skills')->nullable()->after('skills');
            }

            if (!Schema::hasColumn('majors', 'journey')) {
                $table->jsonb('journey')->nullable()->after('target_skills');
            }

            if (!Schema::hasColumn('majors', 'career_paths')) {
                $table->jsonb('career_paths')->nullable()->after('career_opportunities');
            }
        });
    }

    public function down(): void
    {
        Schema::table('majors', function (Blueprint $table) {
            foreach ([
                'status',
                'degree',
                'duration_years',
                'track_ids',
                'admission_rate',
                'goals',
                'qualifications',
                'skills',
                'target_skills',
                'journey',
                'career_paths',
            ] as $column) {
                if (Schema::hasColumn('majors', $column)) {
                    $table->dropColumn($column);
                }
            }
        });
    }
};
