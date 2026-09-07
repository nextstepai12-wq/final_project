<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/**
 * ==============================================================================
 * إضافة بروفايل الأبعاد الثمانية + التصنيف العام (العائلة) لجدول majors
 * ==============================================================================
 * هذا العمود إثرائي بحت (Descriptive/Metadata) — لا علاقة له بآلية احتساب
 * نسبة التوافق الحالية بالاستبيان (survey_question_options.option_value +
 * survey_questions.interest_id). الهدف منه:
 *
 * 1) عرض للطالب بصفحة تفاصيل التخصص/نتائج التوصية: "هذا التخصص يعتمد
 *    عليك تحليلياً بنسبة كذا، تقنياً بنسبة كذا..." (8 أبعاد، مقياس 0-3
 *    لكل بعد، من ملف "1-عائلات التخصصات").
 *
 * 2) تصنيف عام (family_group) مستقل عن "الميول" (academic_interests)
 *    الحالية — مفيد مستقبلاً لما تُضاف جامعات غير UCAS وتخصصات جديدة،
 *    عشان نعرف نصنّفها بسرعة ضمن إحدى الـ13 عائلة العامة، بغض النظر
 *    عن أي عمادة/جامعة هي تابعة.
 */
return new class extends Migration
{
    public function up(): void
    {
        Schema::table('majors', function (Blueprint $table) {
            // 8 أبعاد الشخصية/المهارة (0 = غير مهم، 3 = أساسي جداً)
            $table->unsignedTinyInteger('trait_analytical')->nullable()->comment('تحليلي');
            $table->unsignedTinyInteger('trait_technical')->nullable()->comment('تقني');
            $table->unsignedTinyInteger('trait_creative')->nullable()->comment('إبداعي');
            $table->unsignedTinyInteger('trait_practical')->nullable()->comment('عملي');
            $table->unsignedTinyInteger('trait_communicative')->nullable()->comment('تواصلي');
            $table->unsignedTinyInteger('trait_leadership')->nullable()->comment('قيادي');
            $table->unsignedTinyInteger('trait_humanitarian')->nullable()->comment('إنساني/خدمي');
            $table->unsignedTinyInteger('trait_precision')->nullable()->comment('دقة وتنظيم');

            // التصنيف العام (إحدى الـ13 عائلة، مثال: "الحوسبة والبرمجيات والذكاء الاصطناعي")
            $table->string('family_group')->nullable()->index();

            // عائلات إضافية للتخصصات متعددة الانتماء (مثال: الهندسة المعمارية = هندسة + تصميم)
            $table->json('secondary_family_groups')->nullable();
        });
    }

    public function down(): void
    {
        Schema::table('majors', function (Blueprint $table) {
            $table->dropColumn([
                'trait_analytical',
                'trait_technical',
                'trait_creative',
                'trait_practical',
                'trait_communicative',
                'trait_leadership',
                'trait_humanitarian',
                'trait_precision',
                'family_group',
                'secondary_family_groups',
            ]);
        });
    }
};
