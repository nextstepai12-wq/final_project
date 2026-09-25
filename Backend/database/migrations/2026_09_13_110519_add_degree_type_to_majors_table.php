<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * تشغيل الهجرة.
     * هذا الملف يقوم بإضافة عمود (نوع الدرجة العلمية) لجدول التخصصات،
     * ويقوم أيضاً بتنظيف جدول التخصصات بحذف جميع الأعمدة الخاصة بالاستبيان
     * التي تم نقلها إلى الجدول الجديد (major_psychometric_profiles).
     */
    public function up(): void
    {
        Schema::table('majors', function (Blueprint $table) {
            // إضافة عمود لتحديد هل التخصص (بكالوريوس، دبلوم، الخ)
            $table->string('degree_type')->nullable()->after('title')->comment('نوع الدرجة العلمية (بكالوريوس، دبلوم، وغيرها)');

            // حذف الأعمدة الخاصة بالاستبيان لتنظيف الجدول
            $columnsToDrop = [
                'family_group',
                'secondary_family_groups',
                'trait_analytical',
                'trait_technical',
                'trait_creative',
                'trait_practical',
                'trait_communicative',
                'trait_leadership',
                'trait_humanitarian',
                'trait_precision',
                'target_analytical',
                'target_technical',
                'target_creative',
                'target_practical',
                'target_communicative',
                'target_leadership',
                'target_humanitarian',
                'target_precision',
            ];

            // التأكد من وجود الأعمدة قبل محاولة حذفها لتجنب الأخطاء
            foreach ($columnsToDrop as $column) {
                if (Schema::hasColumn('majors', $column)) {
                    $table->dropColumn($column);
                }
            }
        });
    }

    /**
     * التراجع عن الهجرة.
     */
    public function down(): void
    {
        Schema::table('majors', function (Blueprint $table) {
            $table->dropColumn('degree_type');
            
            // ملاحظة: في حالة الـ down لا نقوم بإعادة إنشاء الأعمدة المحذوفة
            // لأن الاعتماد أصبح على الجدول الجديد بالكامل.
        });
    }
};
