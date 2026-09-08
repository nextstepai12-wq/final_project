<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/**
 * ==============================================================================
 * إضافة أهداف الأبعاد الثمانية لـ majors + family_code لـ academic_interests
 * ==============================================================================
 */
return new class extends Migration
{
    public function up(): void
    {
        // 1. إضافة أهداف الأبعاد الثمانية لجدول majors
        Schema::table('majors', function (Blueprint $table) {
            $table->unsignedTinyInteger('target_analytical')->nullable()->comment('تحليلي - هدف (0-100)');
            $table->unsignedTinyInteger('target_technical')->nullable()->comment('تقني - هدف (0-100)');
            $table->unsignedTinyInteger('target_creative')->nullable()->comment('إبداعي - هدف (0-100)');
            $table->unsignedTinyInteger('target_practical')->nullable()->comment('عملي - هدف (0-100)');
            $table->unsignedTinyInteger('target_communicative')->nullable()->comment('تواصلي - هدف (0-100)');
            $table->unsignedTinyInteger('target_leadership')->nullable()->comment('قيادي - هدف (0-100)');
            $table->unsignedTinyInteger('target_humanitarian')->nullable()->comment('إنساني/خدمي - هدف (0-100)');
            $table->unsignedTinyInteger('target_precision')->nullable()->comment('دقة وتنظيم - هدف (0-100)');
        });

        // 2. إضافة كود العائلة (F1 - F13) لجدول الميول academic_interests إذا لم يكن موجوداً
        if (!Schema::hasColumn('academic_interests', 'family_code')) {
            Schema::table('academic_interests', function (Blueprint $table) {
                $table->string('family_code', 20)->nullable()->index()->after('name');
            });
        }

        // 3. جعل option_value نصاً حراً (Text) ليقبل أوزان الـ JSON بأي حجم بأمان
        Schema::table('survey_question_options', function (Blueprint $table) {
            $table->text('option_value')->change();
        });
    }

    public function down(): void
    {
        Schema::table('majors', function (Blueprint $table) {
            $table->dropColumn([
                'target_analytical',
                'target_technical',
                'target_creative',
                'target_practical',
                'target_communicative',
                'target_leadership',
                'target_humanitarian',
                'target_precision',
            ]);
        });

        if (Schema::hasColumn('academic_interests', 'family_code')) {
            Schema::table('academic_interests', function (Blueprint $table) {
                $table->dropColumn('family_code');
            });
        }
    }
};
