<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * تشغيل الهجرة (إنشاء الجدول).
     * هذا الجدول مخصص لفصل جميع البيانات السيكومترية (الاستبيان) عن جدول التخصصات الأساسي.
     */
    public function up(): void
    {
        Schema::create('major_psychometric_profiles', function (Blueprint $table) {
            $table->id();
            
            // ربط هذا السجل بتخصص معين في جدول التخصصات (علاقة 1 إلى 1)
            $table->foreignId('major_id')->constrained()->cascadeOnDelete();
            
            // التصنيف العام للتخصص ضمن عائلات التخصصات (مثل: حوسبة، هندسة، تربية)
            $table->string('family_code', 20)->nullable()->index()->comment('كود عائلة التخصص');
            $table->string('family_group')->nullable()->index()->comment('اسم عائلة التخصص');
            $table->json('secondary_family_groups')->nullable()->comment('العائلات الإضافية للتخصصات المشتركة');

            // --- أوزان الأهمية (Traits) ---
            // تحدد مدى أهمية كل مهارة لهذا التخصص (من 0 إلى 3)
            $table->unsignedTinyInteger('trait_analytical')->nullable()->comment('أهمية التفكير التحليلي');
            $table->unsignedTinyInteger('trait_technical')->nullable()->comment('أهمية المهارة التقنية');
            $table->unsignedTinyInteger('trait_creative')->nullable()->comment('أهمية الإبداع');
            $table->unsignedTinyInteger('trait_practical')->nullable()->comment('أهمية الجانب العملي');
            $table->unsignedTinyInteger('trait_communicative')->nullable()->comment('أهمية مهارات التواصل');
            $table->unsignedTinyInteger('trait_leadership')->nullable()->comment('أهمية القيادة');
            $table->unsignedTinyInteger('trait_humanitarian')->nullable()->comment('أهمية الجانب الإنساني');
            $table->unsignedTinyInteger('trait_precision')->nullable()->comment('أهمية الدقة والتنظيم');

            // --- النسب المطلوبة (Targets) ---
            // تحدد النسبة المئوية المثالية التي يفضل أن يمتلكها الطالب للنجاح في هذا التخصص (من 0 إلى 100)
            $table->unsignedTinyInteger('target_analytical')->nullable()->comment('النسبة المطلوبة: تحليلي');
            $table->unsignedTinyInteger('target_technical')->nullable()->comment('النسبة المطلوبة: تقني');
            $table->unsignedTinyInteger('target_creative')->nullable()->comment('النسبة المطلوبة: إبداعي');
            $table->unsignedTinyInteger('target_practical')->nullable()->comment('النسبة المطلوبة: عملي');
            $table->unsignedTinyInteger('target_communicative')->nullable()->comment('النسبة المطلوبة: تواصلي');
            $table->unsignedTinyInteger('target_leadership')->nullable()->comment('النسبة المطلوبة: قيادي');
            $table->unsignedTinyInteger('target_humanitarian')->nullable()->comment('النسبة المطلوبة: إنساني');
            $table->unsignedTinyInteger('target_precision')->nullable()->comment('النسبة المطلوبة: دقة وتنظيم');

            $table->timestamps();
        });
    }

    /**
     * التراجع عن الهجرة (حذف الجدول).
     */
    public function down(): void
    {
        Schema::dropIfExists('major_psychometric_profiles');
    }
};
