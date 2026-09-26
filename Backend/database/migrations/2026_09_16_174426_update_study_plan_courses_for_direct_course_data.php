<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('study_plan_courses', function (Blueprint $table) {
            // يبقى لدعم البيانات القديمة المرتبطة بجدول courses
            $table->foreignId('course_id')
                ->nullable()
                ->change();

            // بيانات المقرر مباشرة داخل الخطة
            $table->string('code', 50)
                ->nullable()
                ->after('course_id');

            $table->string('name_ar')
                ->nullable()
                ->after('code');

            $table->string('name_en')
                ->nullable()
                ->after('name_ar');

            $table->unsignedTinyInteger('credit_hours')
                ->nullable()
                ->after('name_en');

            $table->enum('course_type', [
                'specialization',
                'college',
                'university',
            ])
                ->nullable()
                ->after('credit_hours');

            $table->unsignedTinyInteger('theory_hours')
                ->nullable()
                ->after('course_type');

            $table->unsignedTinyInteger('practical_hours')
                ->nullable()
                ->after('theory_hours');
        });
    }

    public function down(): void
    {
        Schema::table('study_plan_courses', function (Blueprint $table) {
            $table->dropColumn([
                'code',
                'name_ar',
                'name_en',
                'credit_hours',
                'course_type',
                'theory_hours',
                'practical_hours',
            ]);

            $table->foreignId('course_id')
                ->nullable(false)
                ->change();
        });
    }
};
