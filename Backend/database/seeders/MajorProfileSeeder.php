<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class MajorProfileSeeder extends Seeder
{
    /**
     * تشغيل السيدر.
     * يقوم بتحديث بيانات الأبعاد الثمانية والعائلة لكل تخصص موجود في جدول majors.
     * يستخدم أسماء التخصصات كما هي موجودة في جميع سيدرات الجامعات.
     * يتم تخطي أي تخصص غير موجود (بدون إدراج جديد).
     */
    public function run(): void
    {
        // ===================================================================
        // مصفوفة البيانات: المفتاح = اسم التخصص (كما هو في قاعدة البيانات)
        // القيمة = مصفوفة الأبعاد الثمانية + family_group + secondary_family_groups
        // تم جمع جميع الأسماء من سيدرات الجامعات المختلفة وتوحيدها.
        // ===================================================================
        $majors = [

            // ----------------------------------------------------------------
            // العائلة 1: الحوسبة والبرمجيات والذكاء الاصطناعي
            // ----------------------------------------------------------------
            'علوم الحاسوب' => [
                'trait_analytical' => 3, 'trait_technical' => 3, 'trait_creative' => 1,
                'trait_practical' => 2, 'trait_communicative' => 1, 'trait_leadership' => 0,
                'trait_humanitarian' => 0, 'trait_precision' => 3,
                'family_group' => 'الحوسبة والبرمجيات والذكاء الاصطناعي',
                'secondary_family_groups' => null,
            ],
            'علم الحاسوب' => [ // من IUGaza و Alaqsa
                'trait_analytical' => 3, 'trait_technical' => 3, 'trait_creative' => 1,
                'trait_practical' => 2, 'trait_communicative' => 1, 'trait_leadership' => 0,
                'trait_humanitarian' => 0, 'trait_precision' => 3,
                'family_group' => 'الحوسبة والبرمجيات والذكاء الاصطناعي',
                'secondary_family_groups' => null,
            ],
            'هندسة الحاسوب' => [
                'trait_analytical' => 3, 'trait_technical' => 3, 'trait_creative' => 1,
                'trait_practical' => 3, 'trait_communicative' => 1, 'trait_leadership' => 1,
                'trait_humanitarian' => 0, 'trait_precision' => 3,
                'family_group' => 'الحوسبة والبرمجيات والذكاء الاصطناعي',
                'secondary_family_groups' => null,
            ],
            'هندسة البرمجيات' => [
                'trait_analytical' => 3, 'trait_technical' => 3, 'trait_creative' => 2,
                'trait_practical' => 2, 'trait_communicative' => 2, 'trait_leadership' => 1,
                'trait_humanitarian' => 0, 'trait_precision' => 3,
                'family_group' => 'الحوسبة والبرمجيات والذكاء الاصطناعي',
                'secondary_family_groups' => null,
            ],
            'تطوير البرمجيات' => [
                'trait_analytical' => 3, 'trait_technical' => 3, 'trait_creative' => 2,
                'trait_practical' => 2, 'trait_communicative' => 1, 'trait_leadership' => 0,
                'trait_humanitarian' => 0, 'trait_precision' => 3,
                'family_group' => 'الحوسبة والبرمجيات والذكاء الاصطناعي',
                'secondary_family_groups' => null,
            ],
            'الذكاء الاصطناعي' => [ // من PalestineUniversity
                'trait_analytical' => 3, 'trait_technical' => 3, 'trait_creative' => 2,
                'trait_practical' => 2, 'trait_communicative' => 1, 'trait_leadership' => 0,
                'trait_humanitarian' => 1, 'trait_precision' => 3,
                'family_group' => 'الحوسبة والبرمجيات والذكاء الاصطناعي',
                'secondary_family_groups' => null,
            ],
            'هندسة الذكاء الاصطناعي' => [
                'trait_analytical' => 3, 'trait_technical' => 3, 'trait_creative' => 2,
                'trait_practical' => 3, 'trait_communicative' => 1, 'trait_leadership' => 1,
                'trait_humanitarian' => 0, 'trait_precision' => 3,
                'family_group' => 'الحوسبة والبرمجيات والذكاء الاصطناعي',
                'secondary_family_groups' => null,
            ],
            'علم البيانات والذكاء الاصطناعي' => [
                'trait_analytical' => 3, 'trait_technical' => 3, 'trait_creative' => 1,
                'trait_practical' => 2, 'trait_communicative' => 1, 'trait_leadership' => 0,
                'trait_humanitarian' => 0, 'trait_precision' => 3,
                'family_group' => 'الحوسبة والبرمجيات والذكاء الاصطناعي',
                'secondary_family_groups' => json_encode(['العلوم والرياضيات والبحث العلمي']),
            ],
            'هندسة النظم الذكية' => [
                'trait_analytical' => 3, 'trait_technical' => 3, 'trait_creative' => 2,
                'trait_practical' => 3, 'trait_communicative' => 1, 'trait_leadership' => 1,
                'trait_humanitarian' => 0, 'trait_precision' => 3,
                'family_group' => 'الحوسبة والبرمجيات والذكاء الاصطناعي',
                'secondary_family_groups' => null,
            ],
            'هندسة النظم الذكية والحاسوب' => [
                'trait_analytical' => 3, 'trait_technical' => 3, 'trait_creative' => 1,
                'trait_practical' => 3, 'trait_communicative' => 1, 'trait_leadership' => 1,
                'trait_humanitarian' => 0, 'trait_precision' => 3,
                'family_group' => 'الحوسبة والبرمجيات والذكاء الاصطناعي',
                'secondary_family_groups' => null,
            ],
            'إنترنت الأشياء والأنظمة الذكية' => [
                'trait_analytical' => 3, 'trait_technical' => 3, 'trait_creative' => 1,
                'trait_practical' => 3, 'trait_communicative' => 1, 'trait_leadership' => 1,
                'trait_humanitarian' => 0, 'trait_precision' => 3,
                'family_group' => 'الحوسبة والبرمجيات والذكاء الاصطناعي',
                'secondary_family_groups' => json_encode(['الأمن السيبراني والشبكات والبنية التحتية', 'الهندسة والتكنولوجيا التطبيقية والطاقة']),
            ],
            'حوسبة الويب' => [
                'trait_analytical' => 2, 'trait_technical' => 3, 'trait_creative' => 2,
                'trait_practical' => 2, 'trait_communicative' => 1, 'trait_leadership' => 0,
                'trait_humanitarian' => 0, 'trait_precision' => 3,
                'family_group' => 'الحوسبة والبرمجيات والذكاء الاصطناعي',
                'secondary_family_groups' => null,
            ],
            'تطوير تطبيقات الإنترنت والموبايل' => [
                'trait_analytical' => 2, 'trait_technical' => 3, 'trait_creative' => 2,
                'trait_practical' => 3, 'trait_communicative' => 1, 'trait_leadership' => 0,
                'trait_humanitarian' => 0, 'trait_precision' => 3,
                'family_group' => 'الحوسبة والبرمجيات والذكاء الاصطناعي',
                'secondary_family_groups' => null,
            ],
            'تصميم وبرمجة تطبيقات الموبايل' => [
                'trait_analytical' => 2, 'trait_technical' => 3, 'trait_creative' => 3,
                'trait_practical' => 3, 'trait_communicative' => 1, 'trait_leadership' => 0,
                'trait_humanitarian' => 0, 'trait_precision' => 2,
                'family_group' => 'الحوسبة والبرمجيات والذكاء الاصطناعي',
                'secondary_family_groups' => null,
            ],
            'الحوسبة المتنقلة وتطبيقات الأجهزة الذكية' => [
                'trait_analytical' => 2, 'trait_technical' => 3, 'trait_creative' => 2,
                'trait_practical' => 3, 'trait_communicative' => 1, 'trait_leadership' => 0,
                'trait_humanitarian' => 0, 'trait_precision' => 3,
                'family_group' => 'الحوسبة والبرمجيات والذكاء الاصطناعي',
                'secondary_family_groups' => null,
            ],
            'البرمجيات وقواعد البيانات' => [
                'trait_analytical' => 3, 'trait_technical' => 3, 'trait_creative' => 1,
                'trait_practical' => 2, 'trait_communicative' => 1, 'trait_leadership' => 0,
                'trait_humanitarian' => 0, 'trait_precision' => 3,
                'family_group' => 'الحوسبة والبرمجيات والذكاء الاصطناعي',
                'secondary_family_groups' => null,
            ],
            'رياضيات فرعي كمبيوتر' => [
                'trait_analytical' => 3, 'trait_technical' => 2, 'trait_creative' => 1,
                'trait_practical' => 1, 'trait_communicative' => 1, 'trait_leadership' => 0,
                'trait_humanitarian' => 0, 'trait_precision' => 3,
                'family_group' => 'الحوسبة والبرمجيات والذكاء الاصطناعي',
                'secondary_family_groups' => null,
            ],
            'الحاسوب وأساليب تدريسه' => [
                'trait_analytical' => 2, 'trait_technical' => 3, 'trait_creative' => 1,
                'trait_practical' => 2, 'trait_communicative' => 3, 'trait_leadership' => 2,
                'trait_humanitarian' => 1, 'trait_precision' => 2,
                'family_group' => 'الحوسبة والبرمجيات والذكاء الاصطناعي',
                'secondary_family_groups' => json_encode(['التربية والتعليم والإرشاد']),
            ],
            'القانون وتكنولوجيا المعلومات' => [
                'trait_analytical' => 3, 'trait_technical' => 2, 'trait_creative' => 1,
                'trait_practical' => 2, 'trait_communicative' => 3, 'trait_leadership' => 2,
                'trait_humanitarian' => 1, 'trait_precision' => 3,
                'family_group' => 'الحوسبة والبرمجيات والذكاء الاصطناعي',
                'secondary_family_groups' => json_encode(['القانون والشريعة والدراسات الإسلامية']),
            ],
            'المحاسبة فرعي تكنولوجيا المعلومات' => [
                'trait_analytical' => 3, 'trait_technical' => 3, 'trait_creative' => 1,
                'trait_practical' => 2, 'trait_communicative' => 1, 'trait_leadership' => 1,
                'trait_humanitarian' => 0, 'trait_precision' => 3,
                'family_group' => 'الحوسبة والبرمجيات والذكاء الاصطناعي',
                'secondary_family_groups' => json_encode(['المحاسبة والمالية والاقتصاد']),
            ],
            // تكنولوجيا المعلومات التطبيقية (من Alaqsa) – تعامل معها كحوسبة
            'تكنولوجيا المعلومات التطبيقية' => [
                'trait_analytical' => 2, 'trait_technical' => 3, 'trait_creative' => 2,
                'trait_practical' => 2, 'trait_communicative' => 1, 'trait_leadership' => 0,
                'trait_humanitarian' => 0, 'trait_precision' => 3,
                'family_group' => 'الحوسبة والبرمجيات والذكاء الاصطناعي',
                'secondary_family_groups' => null,
            ],
            // تصميم وتطوير مواقع الويب (من UCAS)
            'تصميم وتطوير مواقع الويب' => [
                'trait_analytical' => 2, 'trait_technical' => 3, 'trait_creative' => 3,
                'trait_practical' => 3, 'trait_communicative' => 1, 'trait_leadership' => 0,
                'trait_humanitarian' => 0, 'trait_precision' => 2,
                'family_group' => 'الحوسبة والبرمجيات والذكاء الاصطناعي',
                'secondary_family_groups' => null,
            ],
            // تصميم وبرمجة ألعاب الموبايل (من UCAS)
            'تصميم وبرمجة ألعاب الموبايل' => [
                'trait_analytical' => 2, 'trait_technical' => 3, 'trait_creative' => 3,
                'trait_practical' => 3, 'trait_communicative' => 1, 'trait_leadership' => 0,
                'trait_humanitarian' => 0, 'trait_precision' => 2,
                'family_group' => 'الحوسبة والبرمجيات والذكاء الاصطناعي',
                'secondary_family_groups' => null,
            ],
            // الأمن السيبراني (من PalestineUniversity) – ينتمي للعائلة 2
            'الأمن السيبراني' => [
                'trait_analytical' => 3, 'trait_technical' => 3, 'trait_creative' => 1,
                'trait_practical' => 3, 'trait_communicative' => 1, 'trait_leadership' => 1,
                'trait_humanitarian' => 0, 'trait_precision' => 3,
                'family_group' => 'الأمن السيبراني والشبكات والبنية التحتية',
                'secondary_family_groups' => null,
            ],

            // ----------------------------------------------------------------
            // العائلة 2: الأمن السيبراني والشبكات والبنية التحتية
            // ----------------------------------------------------------------
            'أمن المعلومات' => [
                'trait_analytical' => 3, 'trait_technical' => 3, 'trait_creative' => 1,
                'trait_practical' => 2, 'trait_communicative' => 1, 'trait_leadership' => 1,
                'trait_humanitarian' => 0, 'trait_precision' => 3,
                'family_group' => 'الأمن السيبراني والشبكات والبنية التحتية',
                'secondary_family_groups' => null,
            ],
            'هندسة أمن المعلومات السيبراني' => [
                'trait_analytical' => 3, 'trait_technical' => 3, 'trait_creative' => 1,
                'trait_practical' => 3, 'trait_communicative' => 1, 'trait_leadership' => 1,
                'trait_humanitarian' => 0, 'trait_precision' => 3,
                'family_group' => 'الأمن السيبراني والشبكات والبنية التحتية',
                'secondary_family_groups' => null,
            ],
            'شبكات الحاسوب والإنترنت' => [
                'trait_analytical' => 3, 'trait_technical' => 3, 'trait_creative' => 1,
                'trait_practical' => 3, 'trait_communicative' => 1, 'trait_leadership' => 1,
                'trait_humanitarian' => 0, 'trait_precision' => 3,
                'family_group' => 'الأمن السيبراني والشبكات والبنية التحتية',
                'secondary_family_groups' => null,
            ],
            'تكنولوجيا الشبكات والهواتف النقالة' => [
                'trait_analytical' => 2, 'trait_technical' => 3, 'trait_creative' => 1,
                'trait_practical' => 3, 'trait_communicative' => 1, 'trait_leadership' => 1,
                'trait_humanitarian' => 0, 'trait_precision' => 3,
                'family_group' => 'الأمن السيبراني والشبكات والبنية التحتية',
                'secondary_family_groups' => null,
            ],

            // ----------------------------------------------------------------
            // العائلة 3: التصميم والفنون والتصميم المكاني
            // ----------------------------------------------------------------
            'التصميم الجرافيكي' => [
                'trait_analytical' => 1, 'trait_technical' => 2, 'trait_creative' => 3,
                'trait_practical' => 2, 'trait_communicative' => 2, 'trait_leadership' => 1,
                'trait_humanitarian' => 1, 'trait_precision' => 2,
                'family_group' => 'التصميم والفنون والتصميم المكاني',
                'secondary_family_groups' => null,
            ],
            'التصميم الجرافيكي والوسائط المتعددة' => [
                'trait_analytical' => 1, 'trait_technical' => 3, 'trait_creative' => 3,
                'trait_practical' => 2, 'trait_communicative' => 2, 'trait_leadership' => 1,
                'trait_humanitarian' => 1, 'trait_precision' => 2,
                'family_group' => 'التصميم والفنون والتصميم المكاني',
                'secondary_family_groups' => null,
            ],
            'الوسائط المتعددة' => [
                'trait_analytical' => 1, 'trait_technical' => 3, 'trait_creative' => 3,
                'trait_practical' => 3, 'trait_communicative' => 2, 'trait_leadership' => 1,
                'trait_humanitarian' => 1, 'trait_precision' => 2,
                'family_group' => 'التصميم والفنون والتصميم المكاني',
                'secondary_family_groups' => null,
            ],
            'تكنولوجيا الوسائط المتعددة' => [
                'trait_analytical' => 1, 'trait_technical' => 3, 'trait_creative' => 3,
                'trait_practical' => 3, 'trait_communicative' => 1, 'trait_leadership' => 1,
                'trait_humanitarian' => 0, 'trait_precision' => 2,
                'family_group' => 'التصميم والفنون والتصميم المكاني',
                'secondary_family_groups' => null,
            ],
            'الوسائط المتعددة للويب والموبايل' => [
                'trait_analytical' => 2, 'trait_technical' => 3, 'trait_creative' => 3,
                'trait_practical' => 3, 'trait_communicative' => 1, 'trait_leadership' => 1,
                'trait_humanitarian' => 0, 'trait_precision' => 2,
                'family_group' => 'التصميم والفنون والتصميم المكاني',
                'secondary_family_groups' => null,
            ],
            'التربية الفنية -- مسار الفنون الرقمية' => [
                'trait_analytical' => 1, 'trait_technical' => 2, 'trait_creative' => 3,
                'trait_practical' => 2, 'trait_communicative' => 3, 'trait_leadership' => 1,
                'trait_humanitarian' => 2, 'trait_precision' => 2,
                'family_group' => 'التصميم والفنون والتصميم المكاني',
                'secondary_family_groups' => null,
            ],
            // من Alaqsa: "التربية الفنية" (بدون مسار)
            'التربية الفنية' => [
                'trait_analytical' => 1, 'trait_technical' => 2, 'trait_creative' => 3,
                'trait_practical' => 2, 'trait_communicative' => 3, 'trait_leadership' => 1,
                'trait_humanitarian' => 2, 'trait_precision' => 2,
                'family_group' => 'التصميم والفنون والتصميم المكاني',
                'secondary_family_groups' => null,
            ],
            'الفنون التشكيلية -- مسار التصميم الجرافيكي' => [
                'trait_analytical' => 1, 'trait_technical' => 1, 'trait_creative' => 3,
                'trait_practical' => 2, 'trait_communicative' => 2, 'trait_leadership' => 1,
                'trait_humanitarian' => 2, 'trait_precision' => 2,
                'family_group' => 'التصميم والفنون والتصميم المكاني',
                'secondary_family_groups' => null,
            ],
            // من Alaqsa: "الفنون التشكيلية/ التصميم الجرافيكي"
            'الفنون التشكيلية/ التصميم الجرافيكي' => [
                'trait_analytical' => 1, 'trait_technical' => 1, 'trait_creative' => 3,
                'trait_practical' => 2, 'trait_communicative' => 2, 'trait_leadership' => 1,
                'trait_humanitarian' => 2, 'trait_precision' => 2,
                'family_group' => 'التصميم والفنون والتصميم المكاني',
                'secondary_family_groups' => null,
            ],
            'التصميم الداخلي' => [
                'trait_analytical' => 2, 'trait_technical' => 2, 'trait_creative' => 3,
                'trait_practical' => 3, 'trait_communicative' => 2, 'trait_leadership' => 1,
                'trait_humanitarian' => 2, 'trait_precision' => 3,
                'family_group' => 'التصميم والفنون والتصميم المكاني',
                'secondary_family_groups' => null,
            ],
            'الديكور والتصميم الداخلي' => [
                'trait_analytical' => 2, 'trait_technical' => 2, 'trait_creative' => 3,
                'trait_practical' => 3, 'trait_communicative' => 2, 'trait_leadership' => 1,
                'trait_humanitarian' => 2, 'trait_precision' => 3,
                'family_group' => 'التصميم والفنون والتصميم المكاني',
                'secondary_family_groups' => null,
            ],
            'الديكور الداخلي' => [
                'trait_analytical' => 1, 'trait_technical' => 2, 'trait_creative' => 3,
                'trait_practical' => 3, 'trait_communicative' => 2, 'trait_leadership' => 1,
                'trait_humanitarian' => 2, 'trait_precision' => 3,
                'family_group' => 'التصميم والفنون والتصميم المكاني',
                'secondary_family_groups' => null,
            ],
            'الهندسة المعمارية' => [
                'trait_analytical' => 3, 'trait_technical' => 2, 'trait_creative' => 3,
                'trait_practical' => 3, 'trait_communicative' => 2, 'trait_leadership' => 2,
                'trait_humanitarian' => 1, 'trait_precision' => 3,
                'family_group' => 'التصميم والفنون والتصميم المكاني',
                'secondary_family_groups' => json_encode(['الهندسة والتكنولوجيا التطبيقية والطاقة']),
            ],
            'الهندسة المعمارية / تكنولوجيا المباني' => [
                'trait_analytical' => 3, 'trait_technical' => 3, 'trait_creative' => 2,
                'trait_practical' => 3, 'trait_communicative' => 1, 'trait_leadership' => 2,
                'trait_humanitarian' => 1, 'trait_precision' => 3,
                'family_group' => 'التصميم والفنون والتصميم المكاني',
                'secondary_family_groups' => json_encode(['الهندسة والتكنولوجيا التطبيقية والطاقة']),
            ],
            'صناعة المحتوى الإعلامي' => [
                'trait_analytical' => 1, 'trait_technical' => 2, 'trait_creative' => 3,
                'trait_practical' => 3, 'trait_communicative' => 3, 'trait_leadership' => 2,
                'trait_humanitarian' => 2, 'trait_precision' => 2,
                'family_group' => 'التصميم والفنون والتصميم المكاني',
                'secondary_family_groups' => json_encode(['الإعلام والاتصال وصناعة المحتوى']),
            ],
            'الإعلام الرقمي' => [
                'trait_analytical' => 2, 'trait_technical' => 3, 'trait_creative' => 3,
                'trait_practical' => 2, 'trait_communicative' => 3, 'trait_leadership' => 2,
                'trait_humanitarian' => 1, 'trait_precision' => 2,
                'family_group' => 'التصميم والفنون والتصميم المكاني',
                'secondary_family_groups' => json_encode(['الإعلام والاتصال وصناعة المحتوى']),
            ],
            // من PalestineUniversity: "صناعة المحتوى والإعلام الرقمي"
            'صناعة المحتوى والإعلام الرقمي' => [
                'trait_analytical' => 2, 'trait_technical' => 3, 'trait_creative' => 3,
                'trait_practical' => 2, 'trait_communicative' => 3, 'trait_leadership' => 2,
                'trait_humanitarian' => 1, 'trait_precision' => 2,
                'family_group' => 'التصميم والفنون والتصميم المكاني',
                'secondary_family_groups' => json_encode(['الإعلام والاتصال وصناعة المحتوى']),
            ],

            // ----------------------------------------------------------------
            // العائلة 4: الإعلام والاتصال وصناعة المحتوى
            // ----------------------------------------------------------------
            'الإعلام' => [
                'trait_analytical' => 2, 'trait_technical' => 1, 'trait_creative' => 2,
                'trait_practical' => 2, 'trait_communicative' => 3, 'trait_leadership' => 2,
                'trait_humanitarian' => 2, 'trait_precision' => 2,
                'family_group' => 'الإعلام والاتصال وصناعة المحتوى',
                'secondary_family_groups' => null,
            ],
            'الصحافة' => [
                'trait_analytical' => 3, 'trait_technical' => 1, 'trait_creative' => 2,
                'trait_practical' => 2, 'trait_communicative' => 3, 'trait_leadership' => 2,
                'trait_humanitarian' => 2, 'trait_precision' => 3,
                'family_group' => 'الإعلام والاتصال وصناعة المحتوى',
                'secondary_family_groups' => null,
            ],
            'الصحافة والإعلام' => [
                'trait_analytical' => 3, 'trait_technical' => 1, 'trait_creative' => 2,
                'trait_practical' => 2, 'trait_communicative' => 3, 'trait_leadership' => 2,
                'trait_humanitarian' => 2, 'trait_precision' => 3,
                'family_group' => 'الإعلام والاتصال وصناعة المحتوى',
                'secondary_family_groups' => null,
            ],
            'الإذاعة والتلفزيون' => [
                'trait_analytical' => 1, 'trait_technical' => 2, 'trait_creative' => 3,
                'trait_practical' => 3, 'trait_communicative' => 3, 'trait_leadership' => 2,
                'trait_humanitarian' => 2, 'trait_precision' => 2,
                'family_group' => 'الإعلام والاتصال وصناعة المحتوى',
                'secondary_family_groups' => null,
            ],
            'العلاقات العامة' => [
                'trait_analytical' => 2, 'trait_technical' => 1, 'trait_creative' => 2,
                'trait_practical' => 2, 'trait_communicative' => 3, 'trait_leadership' => 3,
                'trait_humanitarian' => 3, 'trait_precision' => 2,
                'family_group' => 'الإعلام والاتصال وصناعة المحتوى',
                'secondary_family_groups' => null,
            ],
            'العلاقات العامة والإعلان' => [
                'trait_analytical' => 2, 'trait_technical' => 2, 'trait_creative' => 3,
                'trait_practical' => 2, 'trait_communicative' => 3, 'trait_leadership' => 3,
                'trait_humanitarian' => 2, 'trait_precision' => 2,
                'family_group' => 'الإعلام والاتصال وصناعة المحتوى',
                'secondary_family_groups' => null,
            ],
            'الإنتاج التلفزيوني والسينمائي' => [
                'trait_analytical' => 1, 'trait_technical' => 2, 'trait_creative' => 3,
                'trait_practical' => 3, 'trait_communicative' => 2, 'trait_leadership' => 2,
                'trait_humanitarian' => 2, 'trait_precision' => 2,
                'family_group' => 'الإعلام والاتصال وصناعة المحتوى',
                'secondary_family_groups' => null,
            ],
            'الصحافة والإعلام -- تكنولوجيا الإذاعة والتلفزيون' => [
                'trait_analytical' => 2, 'trait_technical' => 3, 'trait_creative' => 3,
                'trait_practical' => 3, 'trait_communicative' => 3, 'trait_leadership' => 2,
                'trait_humanitarian' => 1, 'trait_precision' => 2,
                'family_group' => 'الإعلام والاتصال وصناعة المحتوى',
                'secondary_family_groups' => null,
            ],
            'الصحافة والإعلام -- علاقات عامة وإعلان' => [
                'trait_analytical' => 2, 'trait_technical' => 2, 'trait_creative' => 3,
                'trait_practical' => 2, 'trait_communicative' => 3, 'trait_leadership' => 3,
                'trait_humanitarian' => 2, 'trait_precision' => 2,
                'family_group' => 'الإعلام والاتصال وصناعة المحتوى',
                'secondary_family_groups' => null,
            ],
            'العلاقات العامة والتسويق' => [
                'trait_analytical' => 2, 'trait_technical' => 2, 'trait_creative' => 3,
                'trait_practical' => 2, 'trait_communicative' => 3, 'trait_leadership' => 3,
                'trait_humanitarian' => 3, 'trait_precision' => 2,
                'family_group' => 'الإعلام والاتصال وصناعة المحتوى',
                'secondary_family_groups' => null,
            ],
            'اللغة الإنجليزية فرعي صحافة وإعلام' => [
                'trait_analytical' => 2, 'trait_technical' => 1, 'trait_creative' => 2,
                'trait_practical' => 1, 'trait_communicative' => 3, 'trait_leadership' => 1,
                'trait_humanitarian' => 2, 'trait_precision' => 2,
                'family_group' => 'الإعلام والاتصال وصناعة المحتوى',
                'secondary_family_groups' => null,
            ],
            'اللغة العربية فرعي صحافة' => [
                'trait_analytical' => 3, 'trait_technical' => 1, 'trait_creative' => 2,
                'trait_practical' => 1, 'trait_communicative' => 3, 'trait_leadership' => 1,
                'trait_humanitarian' => 2, 'trait_precision' => 3,
                'family_group' => 'الإعلام والاتصال وصناعة المحتوى',
                'secondary_family_groups' => null,
            ],
            'العلوم السياسية والإعلام' => [
                'trait_analytical' => 3, 'trait_technical' => 1, 'trait_creative' => 2,
                'trait_practical' => 2, 'trait_communicative' => 3, 'trait_leadership' => 3,
                'trait_humanitarian' => 2, 'trait_precision' => 3,
                'family_group' => 'الإعلام والاتصال وصناعة المحتوى',
                'secondary_family_groups' => json_encode(['اللغات والآداب والعلوم الإنسانية والاجتماعية']),
            ],
            'الدعوة والإعلام' => [
                'trait_analytical' => 2, 'trait_technical' => 1, 'trait_creative' => 2,
                'trait_practical' => 2, 'trait_communicative' => 3, 'trait_leadership' => 3,
                'trait_humanitarian' => 3, 'trait_precision' => 2,
                'family_group' => 'الإعلام والاتصال وصناعة المحتوى',
                'secondary_family_groups' => null,
            ],
            // من UCAS: "الإعلام وتكنولوجيا الاتصال"
            'الإعلام وتكنولوجيا الاتصال' => [
                'trait_analytical' => 2, 'trait_technical' => 3, 'trait_creative' => 2,
                'trait_practical' => 2, 'trait_communicative' => 3, 'trait_leadership' => 2,
                'trait_humanitarian' => 1, 'trait_precision' => 2,
                'family_group' => 'الإعلام والاتصال وصناعة المحتوى',
                'secondary_family_groups' => null,
            ],
            'التسويق الرقمي' => [
                'trait_analytical' => 2, 'trait_technical' => 3, 'trait_creative' => 3,
                'trait_practical' => 2, 'trait_communicative' => 3, 'trait_leadership' => 3,
                'trait_humanitarian' => 2, 'trait_precision' => 2,
                'family_group' => 'الإعلام والاتصال وصناعة المحتوى',
                'secondary_family_groups' => json_encode(['إدارة الأعمال والتسويق وريادة الأعمال']),
            ],

            // ----------------------------------------------------------------
            // العائلة 5: إدارة الأعمال والتسويق وريادة الأعمال
            // ----------------------------------------------------------------
            'إدارة الأعمال' => [
                'trait_analytical' => 2, 'trait_technical' => 1, 'trait_creative' => 2,
                'trait_practical' => 2, 'trait_communicative' => 3, 'trait_leadership' => 3,
                'trait_humanitarian' => 2, 'trait_precision' => 2,
                'family_group' => 'إدارة الأعمال والتسويق وريادة الأعمال',
                'secondary_family_groups' => null,
            ],
            'إدارة الأعمال باللغة العربية' => [
                'trait_analytical' => 2, 'trait_technical' => 1, 'trait_creative' => 2,
                'trait_practical' => 2, 'trait_communicative' => 3, 'trait_leadership' => 3,
                'trait_humanitarian' => 2, 'trait_precision' => 2,
                'family_group' => 'إدارة الأعمال والتسويق وريادة الأعمال',
                'secondary_family_groups' => null,
            ],
            'إدارة الأعمال باللغة الإنجليزية' => [
                'trait_analytical' => 2, 'trait_technical' => 1, 'trait_creative' => 2,
                'trait_practical' => 2, 'trait_communicative' => 3, 'trait_leadership' => 3,
                'trait_humanitarian' => 2, 'trait_precision' => 2,
                'family_group' => 'إدارة الأعمال والتسويق وريادة الأعمال',
                'secondary_family_groups' => null,
            ],
            'الإدارة التكنولوجية' => [
                'trait_analytical' => 2, 'trait_technical' => 3, 'trait_creative' => 2,
                'trait_practical' => 2, 'trait_communicative' => 2, 'trait_leadership' => 3,
                'trait_humanitarian' => 1, 'trait_precision' => 2,
                'family_group' => 'إدارة الأعمال والتسويق وريادة الأعمال',
                'secondary_family_groups' => null,
            ],
            'إدارة الأعمال -- ريادة وابتكار' => [
                'trait_analytical' => 2, 'trait_technical' => 2, 'trait_creative' => 3,
                'trait_practical' => 3, 'trait_communicative' => 3, 'trait_leadership' => 3,
                'trait_humanitarian' => 2, 'trait_precision' => 1,
                'family_group' => 'إدارة الأعمال والتسويق وريادة الأعمال',
                'secondary_family_groups' => null,
            ],
            'التسويق الإلكتروني' => [
                'trait_analytical' => 2, 'trait_technical' => 3, 'trait_creative' => 3,
                'trait_practical' => 2, 'trait_communicative' => 3, 'trait_leadership' => 2,
                'trait_humanitarian' => 2, 'trait_precision' => 2,
                'family_group' => 'إدارة الأعمال والتسويق وريادة الأعمال',
                'secondary_family_groups' => null,
            ],
            'التسويق والتجارة الإلكترونية' => [
                'trait_analytical' => 2, 'trait_technical' => 3, 'trait_creative' => 3,
                'trait_practical' => 3, 'trait_communicative' => 3, 'trait_leadership' => 3,
                'trait_humanitarian' => 2, 'trait_precision' => 2,
                'family_group' => 'إدارة الأعمال والتسويق وريادة الأعمال',
                'secondary_family_groups' => null,
            ],
            'التجارة الإلكترونية' => [
                'trait_analytical' => 2, 'trait_technical' => 3, 'trait_creative' => 2,
                'trait_practical' => 3, 'trait_communicative' => 2, 'trait_leadership' => 3,
                'trait_humanitarian' => 1, 'trait_precision' => 3,
                'family_group' => 'إدارة الأعمال والتسويق وريادة الأعمال',
                'secondary_family_groups' => null,
            ],
            'إدارة وأتمتة المكاتب' => [
                'trait_analytical' => 2, 'trait_technical' => 2, 'trait_creative' => 1,
                'trait_practical' => 3, 'trait_communicative' => 2, 'trait_leadership' => 2,
                'trait_humanitarian' => 1, 'trait_precision' => 3,
                'family_group' => 'إدارة الأعمال والتسويق وريادة الأعمال',
                'secondary_family_groups' => null,
            ],
            'إدارة المكاتب الرقمية' => [
                'trait_analytical' => 2, 'trait_technical' => 3, 'trait_creative' => 1,
                'trait_practical' => 3, 'trait_communicative' => 2, 'trait_leadership' => 2,
                'trait_humanitarian' => 1, 'trait_precision' => 3,
                'family_group' => 'إدارة الأعمال والتسويق وريادة الأعمال',
                'secondary_family_groups' => null,
            ],
            'السكرتاريا' => [
                'trait_analytical' => 1, 'trait_technical' => 1, 'trait_creative' => 1,
                'trait_practical' => 2, 'trait_communicative' => 3, 'trait_leadership' => 1,
                'trait_humanitarian' => 2, 'trait_precision' => 3,
                'family_group' => 'إدارة الأعمال والتسويق وريادة الأعمال',
                'secondary_family_groups' => null,
            ],
            'الاقتصاد الرقمي وتكنولوجيا المال' => [
                'trait_analytical' => 3, 'trait_technical' => 3, 'trait_creative' => 1,
                'trait_practical' => 2, 'trait_communicative' => 2, 'trait_leadership' => 2,
                'trait_humanitarian' => 1, 'trait_precision' => 3,
                'family_group' => 'إدارة الأعمال والتسويق وريادة الأعمال',
                'secondary_family_groups' => json_encode(['المحاسبة والمالية والاقتصاد', 'الحوسبة والبرمجيات والذكاء الاصطناعي']),
            ],
            // من PalestineUniversity: "التكنولوجيا المالية"
            'التكنولوجيا المالية' => [
                'trait_analytical' => 3, 'trait_technical' => 3, 'trait_creative' => 1,
                'trait_practical' => 2, 'trait_communicative' => 2, 'trait_leadership' => 2,
                'trait_humanitarian' => 1, 'trait_precision' => 3,
                'family_group' => 'إدارة الأعمال والتسويق وريادة الأعمال',
                'secondary_family_groups' => json_encode(['المحاسبة والمالية والاقتصاد', 'الحوسبة والبرمجيات والذكاء الاصطناعي']),
            ],
            // من Alaqsa: "النظم الإدارية والتجارية المعاصرة"
            'النظم الإدارية والتجارية المعاصرة' => [
                'trait_analytical' => 2, 'trait_technical' => 2, 'trait_creative' => 2,
                'trait_practical' => 2, 'trait_communicative' => 3, 'trait_leadership' => 3,
                'trait_humanitarian' => 1, 'trait_precision' => 2,
                'family_group' => 'إدارة الأعمال والتسويق وريادة الأعمال',
                'secondary_family_groups' => null,
            ],

            // ----------------------------------------------------------------
            // العائلة 6: المحاسبة والمالية والاقتصاد
            // ----------------------------------------------------------------
            'المحاسبة' => [
                'trait_analytical' => 3, 'trait_technical' => 2, 'trait_creative' => 0,
                'trait_practical' => 2, 'trait_communicative' => 1, 'trait_leadership' => 1,
                'trait_humanitarian' => 0, 'trait_precision' => 3,
                'family_group' => 'المحاسبة والمالية والاقتصاد',
                'secondary_family_groups' => null,
            ],
            'المحاسبة باللغة العربية' => [
                'trait_analytical' => 3, 'trait_technical' => 2, 'trait_creative' => 0,
                'trait_practical' => 2, 'trait_communicative' => 1, 'trait_leadership' => 1,
                'trait_humanitarian' => 0, 'trait_precision' => 3,
                'family_group' => 'المحاسبة والمالية والاقتصاد',
                'secondary_family_groups' => null,
            ],
            'المحاسبة باللغة الإنجليزية' => [
                'trait_analytical' => 3, 'trait_technical' => 2, 'trait_creative' => 0,
                'trait_practical' => 2, 'trait_communicative' => 1, 'trait_leadership' => 1,
                'trait_humanitarian' => 0, 'trait_precision' => 3,
                'family_group' => 'المحاسبة والمالية والاقتصاد',
                'secondary_family_groups' => null,
            ],
            'المحاسبة الرقمية' => [
                'trait_analytical' => 3, 'trait_technical' => 3, 'trait_creative' => 0,
                'trait_practical' => 2, 'trait_communicative' => 1, 'trait_leadership' => 1,
                'trait_humanitarian' => 0, 'trait_precision' => 3,
                'family_group' => 'المحاسبة والمالية والاقتصاد',
                'secondary_family_groups' => null,
            ],
            'المحاسبة التطبيقية' => [
                'trait_analytical' => 3, 'trait_technical' => 2, 'trait_creative' => 0,
                'trait_practical' => 3, 'trait_communicative' => 1, 'trait_leadership' => 1,
                'trait_humanitarian' => 0, 'trait_precision' => 3,
                'family_group' => 'المحاسبة والمالية والاقتصاد',
                'secondary_family_groups' => null,
            ],
            'المحاسبة المحوسبة' => [
                'trait_analytical' => 3, 'trait_technical' => 3, 'trait_creative' => 0,
                'trait_practical' => 2, 'trait_communicative' => 1, 'trait_leadership' => 1,
                'trait_humanitarian' => 0, 'trait_precision' => 3,
                'family_group' => 'المحاسبة والمالية والاقتصاد',
                'secondary_family_groups' => null,
            ],
            'العلوم المالية والمصرفية' => [
                'trait_analytical' => 3, 'trait_technical' => 2, 'trait_creative' => 1,
                'trait_practical' => 2, 'trait_communicative' => 2, 'trait_leadership' => 2,
                'trait_humanitarian' => 1, 'trait_precision' => 3,
                'family_group' => 'المحاسبة والمالية والاقتصاد',
                'secondary_family_groups' => null,
            ],
            'الاقتصاد' => [
                'trait_analytical' => 3, 'trait_technical' => 2, 'trait_creative' => 1,
                'trait_practical' => 2, 'trait_communicative' => 2, 'trait_leadership' => 2,
                'trait_humanitarian' => 1, 'trait_precision' => 2,
                'family_group' => 'المحاسبة والمالية والاقتصاد',
                'secondary_family_groups' => null,
            ],
            'الاقتصاد والعلوم السياسية' => [
                'trait_analytical' => 3, 'trait_technical' => 1, 'trait_creative' => 1,
                'trait_practical' => 2, 'trait_communicative' => 3, 'trait_leadership' => 3,
                'trait_humanitarian' => 2, 'trait_precision' => 2,
                'family_group' => 'المحاسبة والمالية والاقتصاد',
                'secondary_family_groups' => null,
            ],
            'الاقتصاد فرعي الإحصاء التطبيقي' => [
                'trait_analytical' => 3, 'trait_technical' => 2, 'trait_creative' => 0,
                'trait_practical' => 2, 'trait_communicative' => 1, 'trait_leadership' => 1,
                'trait_humanitarian' => 0, 'trait_precision' => 3,
                'family_group' => 'المحاسبة والمالية والاقتصاد',
                'secondary_family_groups' => json_encode(['العلوم والرياضيات والبحث العلمي']),
            ],

            // ----------------------------------------------------------------
            // العائلة 7: الهندسة والتكنولوجيا التطبيقية والطاقة
            // ----------------------------------------------------------------
            'الهندسة المدنية' => [
                'trait_analytical' => 3, 'trait_technical' => 2, 'trait_creative' => 2,
                'trait_practical' => 3, 'trait_communicative' => 2, 'trait_leadership' => 2,
                'trait_humanitarian' => 0, 'trait_precision' => 3,
                'family_group' => 'الهندسة والتكنولوجيا التطبيقية والطاقة',
                'secondary_family_groups' => null,
            ],
            // من UCAS: "الهندسة المدنية (دبلوم)" – نعطيها نفس البيانات
            'الهندسة المدنية (دبلوم)' => [
                'trait_analytical' => 3, 'trait_technical' => 2, 'trait_creative' => 2,
                'trait_practical' => 3, 'trait_communicative' => 2, 'trait_leadership' => 2,
                'trait_humanitarian' => 0, 'trait_precision' => 3,
                'family_group' => 'الهندسة والتكنولوجيا التطبيقية والطاقة',
                'secondary_family_groups' => null,
            ],
            'هندسة التشييد وإدارة المشاريع' => [
                'trait_analytical' => 3, 'trait_technical' => 2, 'trait_creative' => 1,
                'trait_practical' => 3, 'trait_communicative' => 3, 'trait_leadership' => 3,
                'trait_humanitarian' => 1, 'trait_precision' => 3,
                'family_group' => 'الهندسة والتكنولوجيا التطبيقية والطاقة',
                'secondary_family_groups' => null,
            ],
            // من UCAS: "هندسة التشييد وإدارة المشاريع (بكالوريوس)"
            'هندسة التشييد وإدارة المشاريع (بكالوريوس)' => [
                'trait_analytical' => 3, 'trait_technical' => 2, 'trait_creative' => 1,
                'trait_practical' => 3, 'trait_communicative' => 3, 'trait_leadership' => 3,
                'trait_humanitarian' => 1, 'trait_precision' => 3,
                'family_group' => 'الهندسة والتكنولوجيا التطبيقية والطاقة',
                'secondary_family_groups' => null,
            ],
            'الهندسة البيئية' => [
                'trait_analytical' => 3, 'trait_technical' => 2, 'trait_creative' => 1,
                'trait_practical' => 3, 'trait_communicative' => 2, 'trait_leadership' => 1,
                'trait_humanitarian' => 3, 'trait_precision' => 3,
                'family_group' => 'الهندسة والتكنولوجيا التطبيقية والطاقة',
                'secondary_family_groups' => json_encode(['العلوم والرياضيات والبحث العلمي']),
            ],
            'الهندسة الكهربائية' => [
                'trait_analytical' => 3, 'trait_technical' => 3, 'trait_creative' => 1,
                'trait_practical' => 3, 'trait_communicative' => 1, 'trait_leadership' => 1,
                'trait_humanitarian' => 0, 'trait_precision' => 3,
                'family_group' => 'الهندسة والتكنولوجيا التطبيقية والطاقة',
                'secondary_family_groups' => null,
            ],
            'الهندسة الميكانيكية' => [
                'trait_analytical' => 3, 'trait_technical' => 3, 'trait_creative' => 2,
                'trait_practical' => 3, 'trait_communicative' => 1, 'trait_leadership' => 1,
                'trait_humanitarian' => 0, 'trait_precision' => 3,
                'family_group' => 'الهندسة والتكنولوجيا التطبيقية والطاقة',
                'secondary_family_groups' => null,
            ],
            'الهندسة الصناعية' => [
                'trait_analytical' => 3, 'trait_technical' => 2, 'trait_creative' => 2,
                'trait_practical' => 3, 'trait_communicative' => 2, 'trait_leadership' => 3,
                'trait_humanitarian' => 1, 'trait_precision' => 3,
                'family_group' => 'الهندسة والتكنولوجيا التطبيقية والطاقة',
                'secondary_family_groups' => null,
            ],
            'هندسة المساحة' => [
                'trait_analytical' => 3, 'trait_technical' => 2, 'trait_creative' => 1,
                'trait_practical' => 3, 'trait_communicative' => 2, 'trait_leadership' => 1,
                'trait_humanitarian' => 0, 'trait_precision' => 3,
                'family_group' => 'الهندسة والتكنولوجيا التطبيقية والطاقة',
                'secondary_family_groups' => null,
            ],
            // من Alazhar: "هندسة المساحة والجيوماتكس"
            'هندسة المساحة والجيوماتكس' => [
                'trait_analytical' => 3, 'trait_technical' => 2, 'trait_creative' => 1,
                'trait_practical' => 3, 'trait_communicative' => 2, 'trait_leadership' => 1,
                'trait_humanitarian' => 0, 'trait_precision' => 3,
                'family_group' => 'الهندسة والتكنولوجيا التطبيقية والطاقة',
                'secondary_family_groups' => null,
            ],
            // من UCAS: "هندسة المساحة (دبلوم)"
            'هندسة المساحة (دبلوم)' => [
                'trait_analytical' => 3, 'trait_technical' => 2, 'trait_creative' => 1,
                'trait_practical' => 3, 'trait_communicative' => 2, 'trait_leadership' => 1,
                'trait_humanitarian' => 0, 'trait_precision' => 3,
                'family_group' => 'الهندسة والتكنولوجيا التطبيقية والطاقة',
                'secondary_family_groups' => null,
            ],
            'تكنولوجيا الأجهزة الإلكترونية' => [
                'trait_analytical' => 2, 'trait_technical' => 3, 'trait_creative' => 1,
                'trait_practical' => 3, 'trait_communicative' => 1, 'trait_leadership' => 1,
                'trait_humanitarian' => 0, 'trait_precision' => 3,
                'family_group' => 'الهندسة والتكنولوجيا التطبيقية والطاقة',
                'secondary_family_groups' => null,
            ],
            // من UCAS: "تكنولوجيا الأجهزة الإلكترونية (دبلوم)"
            'تكنولوجيا الأجهزة الإلكترونية (دبلوم)' => [
                'trait_analytical' => 2, 'trait_technical' => 3, 'trait_creative' => 1,
                'trait_practical' => 3, 'trait_communicative' => 1, 'trait_leadership' => 1,
                'trait_humanitarian' => 0, 'trait_precision' => 3,
                'family_group' => 'الهندسة والتكنولوجيا التطبيقية والطاقة',
                'secondary_family_groups' => null,
            ],
            'تكنولوجيا الطاقة الشمسية' => [
                'trait_analytical' => 3, 'trait_technical' => 3, 'trait_creative' => 1,
                'trait_practical' => 3, 'trait_communicative' => 1, 'trait_leadership' => 1,
                'trait_humanitarian' => 1, 'trait_precision' => 3,
                'family_group' => 'الهندسة والتكنولوجيا التطبيقية والطاقة',
                'secondary_family_groups' => null,
            ],
            // من UCAS: "تكنولوجيا الطاقة الشمسية (دبلوم)"
            'تكنولوجيا الطاقة الشمسية (دبلوم)' => [
                'trait_analytical' => 3, 'trait_technical' => 3, 'trait_creative' => 1,
                'trait_practical' => 3, 'trait_communicative' => 1, 'trait_leadership' => 1,
                'trait_humanitarian' => 1, 'trait_precision' => 3,
                'family_group' => 'الهندسة والتكنولوجيا التطبيقية والطاقة',
                'secondary_family_groups' => null,
            ],
            'هندسة إلكترونيات السيارات' => [
                'trait_analytical' => 3, 'trait_technical' => 3, 'trait_creative' => 1,
                'trait_practical' => 3, 'trait_communicative' => 1, 'trait_leadership' => 1,
                'trait_humanitarian' => 0, 'trait_precision' => 3,
                'family_group' => 'الهندسة والتكنولوجيا التطبيقية والطاقة',
                'secondary_family_groups' => null,
            ],
            // من UCAS: "هندسة إلكترونيات السيارات (دبلوم)"
            'هندسة إلكترونيات السيارات (دبلوم)' => [
                'trait_analytical' => 3, 'trait_technical' => 3, 'trait_creative' => 1,
                'trait_practical' => 3, 'trait_communicative' => 1, 'trait_leadership' => 1,
                'trait_humanitarian' => 0, 'trait_precision' => 3,
                'family_group' => 'الهندسة والتكنولوجيا التطبيقية والطاقة',
                'secondary_family_groups' => null,
            ],
            'مهندس زراعي مساعد' => [
                'trait_analytical' => 2, 'trait_technical' => 1, 'trait_creative' => 1,
                'trait_practical' => 3, 'trait_communicative' => 2, 'trait_leadership' => 1,
                'trait_humanitarian' => 2, 'trait_precision' => 2,
                'family_group' => 'الهندسة والتكنولوجيا التطبيقية والطاقة',
                'secondary_family_groups' => null,
            ],
            // من UCAS: "مهندس زراعي (مساعد) (دبلوم)"
            'مهندس زراعي (مساعد) (دبلوم)' => [
                'trait_analytical' => 2, 'trait_technical' => 1, 'trait_creative' => 1,
                'trait_practical' => 3, 'trait_communicative' => 2, 'trait_leadership' => 1,
                'trait_humanitarian' => 2, 'trait_precision' => 2,
                'family_group' => 'الهندسة والتكنولوجيا التطبيقية والطاقة',
                'secondary_family_groups' => null,
            ],
            // من IUGaza: "الإنتاج النباتي" – نضعه في الهندسة الزراعية
            'الإنتاج النباتي' => [
                'trait_analytical' => 2, 'trait_technical' => 1, 'trait_creative' => 1,
                'trait_practical' => 3, 'trait_communicative' => 2, 'trait_leadership' => 1,
                'trait_humanitarian' => 2, 'trait_precision' => 2,
                'family_group' => 'الهندسة والتكنولوجيا التطبيقية والطاقة',
                'secondary_family_groups' => null,
            ],

            // ----------------------------------------------------------------
            // العائلة 8: العلوم والرياضيات والبحث العلمي
            // ----------------------------------------------------------------
            'الرياضيات' => [
                'trait_analytical' => 3, 'trait_technical' => 1, 'trait_creative' => 1,
                'trait_practical' => 1, 'trait_communicative' => 1, 'trait_leadership' => 0,
                'trait_humanitarian' => 0, 'trait_precision' => 3,
                'family_group' => 'العلوم والرياضيات والبحث العلمي',
                'secondary_family_groups' => null,
            ],
            'الفيزياء' => [
                'trait_analytical' => 3, 'trait_technical' => 2, 'trait_creative' => 2,
                'trait_practical' => 2, 'trait_communicative' => 1, 'trait_leadership' => 0,
                'trait_humanitarian' => 0, 'trait_precision' => 3,
                'family_group' => 'العلوم والرياضيات والبحث العلمي',
                'secondary_family_groups' => null,
            ],
            'الكيمياء' => [
                'trait_analytical' => 3, 'trait_technical' => 2, 'trait_creative' => 1,
                'trait_practical' => 3, 'trait_communicative' => 1, 'trait_leadership' => 0,
                'trait_humanitarian' => 0, 'trait_precision' => 3,
                'family_group' => 'العلوم والرياضيات والبحث العلمي',
                'secondary_family_groups' => null,
            ],
            'الأحياء' => [
                'trait_analytical' => 3, 'trait_technical' => 1, 'trait_creative' => 1,
                'trait_practical' => 2, 'trait_communicative' => 1, 'trait_leadership' => 0,
                'trait_humanitarian' => 2, 'trait_precision' => 3,
                'family_group' => 'العلوم والرياضيات والبحث العلمي',
                'secondary_family_groups' => null,
            ],
            'الكيمياء الحيوية' => [
                'trait_analytical' => 3, 'trait_technical' => 2, 'trait_creative' => 1,
                'trait_practical' => 3, 'trait_communicative' => 1, 'trait_leadership' => 0,
                'trait_humanitarian' => 2, 'trait_precision' => 3,
                'family_group' => 'العلوم والرياضيات والبحث العلمي',
                'secondary_family_groups' => null,
            ],
            'التكنولوجيا الحيوية' => [
                'trait_analytical' => 3, 'trait_technical' => 2, 'trait_creative' => 2,
                'trait_practical' => 3, 'trait_communicative' => 1, 'trait_leadership' => 1,
                'trait_humanitarian' => 2, 'trait_precision' => 3,
                'family_group' => 'العلوم والرياضيات والبحث العلمي',
                'secondary_family_groups' => null,
            ],
            'علوم الأرض والبيئة' => [
                'trait_analytical' => 3, 'trait_technical' => 2, 'trait_creative' => 1,
                'trait_practical' => 3, 'trait_communicative' => 2, 'trait_leadership' => 1,
                'trait_humanitarian' => 3, 'trait_precision' => 3,
                'family_group' => 'العلوم والرياضيات والبحث العلمي',
                'secondary_family_groups' => null,
            ],
            // من IUGaza: "علوم البحار"
            'علوم البحار' => [
                'trait_analytical' => 3, 'trait_technical' => 2, 'trait_creative' => 1,
                'trait_practical' => 3, 'trait_communicative' => 2, 'trait_leadership' => 1,
                'trait_humanitarian' => 3, 'trait_precision' => 3,
                'family_group' => 'العلوم والرياضيات والبحث العلمي',
                'secondary_family_groups' => null,
            ],
            'العلوم الطبية المخبرية' => [
                'trait_analytical' => 3, 'trait_technical' => 2, 'trait_creative' => 0,
                'trait_practical' => 3, 'trait_communicative' => 1, 'trait_leadership' => 0,
                'trait_humanitarian' => 3, 'trait_precision' => 3,
                'family_group' => 'العلوم والرياضيات والبحث العلمي',
                'secondary_family_groups' => null,
            ],

            // ----------------------------------------------------------------
            // العائلة 9: الطب والعلوم الصحية والرعاية
            // ----------------------------------------------------------------
            'الطب البشري' => [
                'trait_analytical' => 3, 'trait_technical' => 2, 'trait_creative' => 1,
                'trait_practical' => 3, 'trait_communicative' => 3, 'trait_leadership' => 3,
                'trait_humanitarian' => 3, 'trait_precision' => 3,
                'family_group' => 'الطب والعلوم الصحية والرعاية',
                'secondary_family_groups' => null,
            ],
            'طب الأسنان' => [
                'trait_analytical' => 3, 'trait_technical' => 2, 'trait_creative' => 2,
                'trait_practical' => 3, 'trait_communicative' => 3, 'trait_leadership' => 2,
                'trait_humanitarian' => 3, 'trait_precision' => 3,
                'family_group' => 'الطب والعلوم الصحية والرعاية',
                'secondary_family_groups' => null,
            ],
            'فني أسنان' => [
                'trait_analytical' => 2, 'trait_technical' => 2, 'trait_creative' => 2,
                'trait_practical' => 3, 'trait_communicative' => 1, 'trait_leadership' => 1,
                'trait_humanitarian' => 1, 'trait_precision' => 3,
                'family_group' => 'الطب والعلوم الصحية والرعاية',
                'secondary_family_groups' => null,
            ],
            'الصيدلة' => [
                'trait_analytical' => 3, 'trait_technical' => 2, 'trait_creative' => 1,
                'trait_practical' => 2, 'trait_communicative' => 2, 'trait_leadership' => 1,
                'trait_humanitarian' => 2, 'trait_precision' => 3,
                'family_group' => 'الطب والعلوم الصحية والرعاية',
                'secondary_family_groups' => null,
            ],
            'دكتور صيدلي' => [
                'trait_analytical' => 3, 'trait_technical' => 2, 'trait_creative' => 1,
                'trait_practical' => 2, 'trait_communicative' => 3, 'trait_leadership' => 2,
                'trait_humanitarian' => 3, 'trait_precision' => 3,
                'family_group' => 'الطب والعلوم الصحية والرعاية',
                'secondary_family_groups' => null,
            ],
            'مساعد صيدلي' => [
                'trait_analytical' => 2, 'trait_technical' => 1, 'trait_creative' => 0,
                'trait_practical' => 3, 'trait_communicative' => 2, 'trait_leadership' => 1,
                'trait_humanitarian' => 3, 'trait_precision' => 3,
                'family_group' => 'الطب والعلوم الصحية والرعاية',
                'secondary_family_groups' => null,
            ],
            'التمريض' => [
                'trait_analytical' => 3, 'trait_technical' => 1, 'trait_creative' => 1,
                'trait_practical' => 3, 'trait_communicative' => 3, 'trait_leadership' => 2,
                'trait_humanitarian' => 3, 'trait_precision' => 3,
                'family_group' => 'الطب والعلوم الصحية والرعاية',
                'secondary_family_groups' => null,
            ],
            // من UCAS: "التمريض (بكالوريوس)" و "التمريض (دبلوم)" - نفس البيانات
            'التمريض (بكالوريوس)' => [
                'trait_analytical' => 3, 'trait_technical' => 1, 'trait_creative' => 1,
                'trait_practical' => 3, 'trait_communicative' => 3, 'trait_leadership' => 2,
                'trait_humanitarian' => 3, 'trait_precision' => 3,
                'family_group' => 'الطب والعلوم الصحية والرعاية',
                'secondary_family_groups' => null,
            ],
            'التمريض (دبلوم)' => [
                'trait_analytical' => 3, 'trait_technical' => 1, 'trait_creative' => 1,
                'trait_practical' => 3, 'trait_communicative' => 3, 'trait_leadership' => 2,
                'trait_humanitarian' => 3, 'trait_precision' => 3,
                'family_group' => 'الطب والعلوم الصحية والرعاية',
                'secondary_family_groups' => null,
            ],
            'القبالة' => [
                'trait_analytical' => 2, 'trait_technical' => 1, 'trait_creative' => 1,
                'trait_practical' => 3, 'trait_communicative' => 3, 'trait_leadership' => 2,
                'trait_humanitarian' => 3, 'trait_precision' => 3,
                'family_group' => 'الطب والعلوم الصحية والرعاية',
                'secondary_family_groups' => null,
            ],
            'البصريات' => [
                'trait_analytical' => 3, 'trait_technical' => 2, 'trait_creative' => 1,
                'trait_practical' => 3, 'trait_communicative' => 3, 'trait_leadership' => 1,
                'trait_humanitarian' => 3, 'trait_precision' => 3,
                'family_group' => 'الطب والعلوم الصحية والرعاية',
                'secondary_family_groups' => null,
            ],
            'العلاج الطبيعي' => [
                'trait_analytical' => 3, 'trait_technical' => 1, 'trait_creative' => 1,
                'trait_practical' => 3, 'trait_communicative' => 3, 'trait_leadership' => 2,
                'trait_humanitarian' => 3, 'trait_precision' => 2,
                'family_group' => 'الطب والعلوم الصحية والرعاية',
                'secondary_family_groups' => null,
            ],
            // من UCAS: "العلاج الطبيعي (دبلوم)"
            'العلاج الطبيعي (دبلوم)' => [
                'trait_analytical' => 3, 'trait_technical' => 1, 'trait_creative' => 1,
                'trait_practical' => 3, 'trait_communicative' => 3, 'trait_leadership' => 2,
                'trait_humanitarian' => 3, 'trait_precision' => 2,
                'family_group' => 'الطب والعلوم الصحية والرعاية',
                'secondary_family_groups' => null,
            ],
            'العلاج الوظيفي' => [
                'trait_analytical' => 2, 'trait_technical' => 1, 'trait_creative' => 2,
                'trait_practical' => 3, 'trait_communicative' => 3, 'trait_leadership' => 2,
                'trait_humanitarian' => 3, 'trait_precision' => 2,
                'family_group' => 'الطب والعلوم الصحية والرعاية',
                'secondary_family_groups' => null,
            ],
            'التغذية الصحية' => [
                'trait_analytical' => 2, 'trait_technical' => 1, 'trait_creative' => 1,
                'trait_practical' => 2, 'trait_communicative' => 3, 'trait_leadership' => 1,
                'trait_humanitarian' => 3, 'trait_precision' => 3,
                'family_group' => 'الطب والعلوم الصحية والرعاية',
                'secondary_family_groups' => null,
            ],
            'التغذية السريرية' => [
                'trait_analytical' => 3, 'trait_technical' => 1, 'trait_creative' => 1,
                'trait_practical' => 2, 'trait_communicative' => 3, 'trait_leadership' => 1,
                'trait_humanitarian' => 3, 'trait_precision' => 3,
                'family_group' => 'الطب والعلوم الصحية والرعاية',
                'secondary_family_groups' => null,
            ],
            // من PalestineUniversity: "التغذية العلاجية"
            'التغذية العلاجية' => [
                'trait_analytical' => 3, 'trait_technical' => 1, 'trait_creative' => 1,
                'trait_practical' => 2, 'trait_communicative' => 3, 'trait_leadership' => 1,
                'trait_humanitarian' => 3, 'trait_precision' => 3,
                'family_group' => 'الطب والعلوم الصحية والرعاية',
                'secondary_family_groups' => null,
            ],
            'تقنيات التصوير الطبي' => [
                'trait_analytical' => 3, 'trait_technical' => 3, 'trait_creative' => 1,
                'trait_practical' => 3, 'trait_communicative' => 2, 'trait_leadership' => 1,
                'trait_humanitarian' => 2, 'trait_precision' => 3,
                'family_group' => 'الطب والعلوم الصحية والرعاية',
                'secondary_family_groups' => null,
            ],
            // من PalestineUniversity: "التصوير الطبي"
            'التصوير الطبي' => [
                'trait_analytical' => 3, 'trait_technical' => 3, 'trait_creative' => 1,
                'trait_practical' => 3, 'trait_communicative' => 2, 'trait_leadership' => 1,
                'trait_humanitarian' => 2, 'trait_precision' => 3,
                'family_group' => 'الطب والعلوم الصحية والرعاية',
                'secondary_family_groups' => null,
            ],
            'التخدير والإنعاش' => [
                'trait_analytical' => 3, 'trait_technical' => 2, 'trait_creative' => 0,
                'trait_practical' => 3, 'trait_communicative' => 3, 'trait_leadership' => 2,
                'trait_humanitarian' => 3, 'trait_precision' => 3,
                'family_group' => 'الطب والعلوم الصحية والرعاية',
                'secondary_family_groups' => null,
            ],
            // من UCAS: "التخدير والإنعاش (دبلوم)"
            'التخدير والإنعاش (دبلوم)' => [
                'trait_analytical' => 3, 'trait_technical' => 2, 'trait_creative' => 0,
                'trait_practical' => 3, 'trait_communicative' => 3, 'trait_leadership' => 2,
                'trait_humanitarian' => 3, 'trait_precision' => 3,
                'family_group' => 'الطب والعلوم الصحية والرعاية',
                'secondary_family_groups' => null,
            ],
            'فني عمليات' => [
                'trait_analytical' => 2, 'trait_technical' => 2, 'trait_creative' => 0,
                'trait_practical' => 3, 'trait_communicative' => 2, 'trait_leadership' => 2,
                'trait_humanitarian' => 2, 'trait_precision' => 3,
                'family_group' => 'الطب والعلوم الصحية والرعاية',
                'secondary_family_groups' => null,
            ],
            // من UCAS: "فني عمليات (دبلوم)"
            'فني عمليات (دبلوم)' => [
                'trait_analytical' => 2, 'trait_technical' => 2, 'trait_creative' => 0,
                'trait_practical' => 3, 'trait_communicative' => 2, 'trait_leadership' => 2,
                'trait_humanitarian' => 2, 'trait_precision' => 3,
                'family_group' => 'الطب والعلوم الصحية والرعاية',
                'secondary_family_groups' => null,
            ],
            'علاج النطق ومشاكل الكلام' => [
                'trait_analytical' => 2, 'trait_technical' => 1, 'trait_creative' => 2,
                'trait_practical' => 2, 'trait_communicative' => 3, 'trait_leadership' => 2,
                'trait_humanitarian' => 3, 'trait_precision' => 2,
                'family_group' => 'الطب والعلوم الصحية والرعاية',
                'secondary_family_groups' => null,
            ],
            // من UCAS: "علاج النطق ومشاكل الكلام (دبلوم)"
            'علاج النطق ومشاكل الكلام (دبلوم)' => [
                'trait_analytical' => 2, 'trait_technical' => 1, 'trait_creative' => 2,
                'trait_practical' => 2, 'trait_communicative' => 3, 'trait_leadership' => 2,
                'trait_humanitarian' => 3, 'trait_precision' => 2,
                'family_group' => 'الطب والعلوم الصحية والرعاية',
                'secondary_family_groups' => null,
            ],
            'التأهيل المجتمعي' => [
                'trait_analytical' => 2, 'trait_technical' => 1, 'trait_creative' => 1,
                'trait_practical' => 3, 'trait_communicative' => 3, 'trait_leadership' => 2,
                'trait_humanitarian' => 3, 'trait_precision' => 2,
                'family_group' => 'الطب والعلوم الصحية والرعاية',
                'secondary_family_groups' => null,
            ],
            // من UCAS: "التأهيل المجتمعي (دبلوم)"
            'التأهيل المجتمعي (دبلوم)' => [
                'trait_analytical' => 2, 'trait_technical' => 1, 'trait_creative' => 1,
                'trait_practical' => 3, 'trait_communicative' => 3, 'trait_leadership' => 2,
                'trait_humanitarian' => 3, 'trait_precision' => 2,
                'family_group' => 'الطب والعلوم الصحية والرعاية',
                'secondary_family_groups' => null,
            ],
            'السكرتاريا الطبية' => [
                'trait_analytical' => 2, 'trait_technical' => 2, 'trait_creative' => 0,
                'trait_practical' => 3, 'trait_communicative' => 3, 'trait_leadership' => 1,
                'trait_humanitarian' => 2, 'trait_precision' => 3,
                'family_group' => 'الطب والعلوم الصحية والرعاية',
                'secondary_family_groups' => null,
            ],
            'السكرتاريا والسجل الطبي' => [
                'trait_analytical' => 2, 'trait_technical' => 2, 'trait_creative' => 0,
                'trait_practical' => 3, 'trait_communicative' => 3, 'trait_leadership' => 1,
                'trait_humanitarian' => 2, 'trait_precision' => 3,
                'family_group' => 'الطب والعلوم الصحية والرعاية',
                'secondary_family_groups' => null,
            ],
            // من UCAS: "السكرتارية والسجل الطبي (دبلوم)"
            'السكرتارية والسجل الطبي (دبلوم)' => [
                'trait_analytical' => 2, 'trait_technical' => 2, 'trait_creative' => 0,
                'trait_practical' => 3, 'trait_communicative' => 3, 'trait_leadership' => 1,
                'trait_humanitarian' => 2, 'trait_precision' => 3,
                'family_group' => 'الطب والعلوم الصحية والرعاية',
                'secondary_family_groups' => null,
            ],

            // ----------------------------------------------------------------
            // العائلة 10: التربية والتعليم والإرشاد
            // ----------------------------------------------------------------
            'التعليم الأساسي' => [
                'trait_analytical' => 2, 'trait_technical' => 1, 'trait_creative' => 2,
                'trait_practical' => 2, 'trait_communicative' => 3, 'trait_leadership' => 2,
                'trait_humanitarian' => 3, 'trait_precision' => 2,
                'family_group' => 'التربية والتعليم والإرشاد',
                'secondary_family_groups' => null,
            ],
            'المرحلة الأساسية' => [
                'trait_analytical' => 2, 'trait_technical' => 1, 'trait_creative' => 2,
                'trait_practical' => 2, 'trait_communicative' => 3, 'trait_leadership' => 2,
                'trait_humanitarian' => 3, 'trait_precision' => 2,
                'family_group' => 'التربية والتعليم والإرشاد',
                'secondary_family_groups' => null,
            ],
            'التربية الأساسية' => [
                'trait_analytical' => 2, 'trait_technical' => 1, 'trait_creative' => 2,
                'trait_practical' => 2, 'trait_communicative' => 3, 'trait_leadership' => 2,
                'trait_humanitarian' => 3, 'trait_precision' => 2,
                'family_group' => 'التربية والتعليم والإرشاد',
                'secondary_family_groups' => null,
            ],
            'التربية الأساسية الأولى' => [
                'trait_analytical' => 2, 'trait_technical' => 1, 'trait_creative' => 2,
                'trait_practical' => 2, 'trait_communicative' => 3, 'trait_leadership' => 2,
                'trait_humanitarian' => 3, 'trait_precision' => 2,
                'family_group' => 'التربية والتعليم والإرشاد',
                'secondary_family_groups' => null,
            ],
            // من UCAS: "التربية الأساسية الأولى (بكالوريوس)"
            'التربية الأساسية الأولى (بكالوريوس)' => [
                'trait_analytical' => 2, 'trait_technical' => 1, 'trait_creative' => 2,
                'trait_practical' => 2, 'trait_communicative' => 3, 'trait_leadership' => 2,
                'trait_humanitarian' => 3, 'trait_precision' => 2,
                'family_group' => 'التربية والتعليم والإرشاد',
                'secondary_family_groups' => null,
            ],
            'تربية الطفل' => [
                'trait_analytical' => 1, 'trait_technical' => 1, 'trait_creative' => 3,
                'trait_practical' => 3, 'trait_communicative' => 3, 'trait_leadership' => 2,
                'trait_humanitarian' => 3, 'trait_precision' => 2,
                'family_group' => 'التربية والتعليم والإرشاد',
                'secondary_family_groups' => null,
            ],
            // من UCAS: "تربية الطفل (معلم صف) (دبلوم)"
            'تربية الطفل (معلم صف) (دبلوم)' => [
                'trait_analytical' => 1, 'trait_technical' => 1, 'trait_creative' => 3,
                'trait_practical' => 3, 'trait_communicative' => 3, 'trait_leadership' => 2,
                'trait_humanitarian' => 3, 'trait_precision' => 2,
                'family_group' => 'التربية والتعليم والإرشاد',
                'secondary_family_groups' => null,
            ],
            'تعليم اللغة العربية' => [
                'trait_analytical' => 3, 'trait_technical' => 1, 'trait_creative' => 2,
                'trait_practical' => 2, 'trait_communicative' => 3, 'trait_leadership' => 2,
                'trait_humanitarian' => 2, 'trait_precision' => 3,
                'family_group' => 'التربية والتعليم والإرشاد',
                'secondary_family_groups' => null,
            ],
            // من Alaqsa: "تعليم اللغة العربية والتربية الإسلامية"
            'تعليم اللغة العربية والتربية الإسلامية' => [
                'trait_analytical' => 3, 'trait_technical' => 1, 'trait_creative' => 2,
                'trait_practical' => 2, 'trait_communicative' => 3, 'trait_leadership' => 2,
                'trait_humanitarian' => 3, 'trait_precision' => 3,
                'family_group' => 'التربية والتعليم والإرشاد',
                'secondary_family_groups' => null,
            ],
            'اللغة العربية وأساليب تدريسها' => [
                'trait_analytical' => 3, 'trait_technical' => 1, 'trait_creative' => 2,
                'trait_practical' => 2, 'trait_communicative' => 3, 'trait_leadership' => 2,
                'trait_humanitarian' => 2, 'trait_precision' => 3,
                'family_group' => 'التربية والتعليم والإرشاد',
                'secondary_family_groups' => null,
            ],
            'تعليم اللغة الإنجليزية' => [
                'trait_analytical' => 2, 'trait_technical' => 1, 'trait_creative' => 2,
                'trait_practical' => 2, 'trait_communicative' => 3, 'trait_leadership' => 2,
                'trait_humanitarian' => 2, 'trait_precision' => 2,
                'family_group' => 'التربية والتعليم والإرشاد',
                'secondary_family_groups' => null,
            ],
            'اللغة الإنجليزية وأساليب تدريسها' => [
                'trait_analytical' => 2, 'trait_technical' => 1, 'trait_creative' => 2,
                'trait_practical' => 2, 'trait_communicative' => 3, 'trait_leadership' => 2,
                'trait_humanitarian' => 2, 'trait_precision' => 2,
                'family_group' => 'التربية والتعليم والإرشاد',
                'secondary_family_groups' => null,
            ],
            'تعليم الرياضيات' => [
                'trait_analytical' => 3, 'trait_technical' => 1, 'trait_creative' => 1,
                'trait_practical' => 2, 'trait_communicative' => 3, 'trait_leadership' => 2,
                'trait_humanitarian' => 2, 'trait_precision' => 3,
                'family_group' => 'التربية والتعليم والإرشاد',
                'secondary_family_groups' => null,
            ],
            'الرياضيات وأساليب تدريسها' => [
                'trait_analytical' => 3, 'trait_technical' => 1, 'trait_creative' => 1,
                'trait_practical' => 2, 'trait_communicative' => 3, 'trait_leadership' => 2,
                'trait_humanitarian' => 2, 'trait_precision' => 3,
                'family_group' => 'التربية والتعليم والإرشاد',
                'secondary_family_groups' => null,
            ],
            'تعليم العلوم' => [
                'trait_analytical' => 3, 'trait_technical' => 1, 'trait_creative' => 2,
                'trait_practical' => 3, 'trait_communicative' => 3, 'trait_leadership' => 2,
                'trait_humanitarian' => 2, 'trait_precision' => 3,
                'family_group' => 'التربية والتعليم والإرشاد',
                'secondary_family_groups' => null,
            ],
            'تعليم الكيمياء' => [
                'trait_analytical' => 3, 'trait_technical' => 1, 'trait_creative' => 1,
                'trait_practical' => 3, 'trait_communicative' => 3, 'trait_leadership' => 2,
                'trait_humanitarian' => 2, 'trait_precision' => 3,
                'family_group' => 'التربية والتعليم والإرشاد',
                'secondary_family_groups' => null,
            ],
            'الكيمياء وأساليب تدريسها' => [
                'trait_analytical' => 3, 'trait_technical' => 1, 'trait_creative' => 1,
                'trait_practical' => 3, 'trait_communicative' => 3, 'trait_leadership' => 2,
                'trait_humanitarian' => 2, 'trait_precision' => 3,
                'family_group' => 'التربية والتعليم والإرشاد',
                'secondary_family_groups' => null,
            ],
            'تعليم الفيزياء' => [
                'trait_analytical' => 3, 'trait_technical' => 1, 'trait_creative' => 2,
                'trait_practical' => 3, 'trait_communicative' => 3, 'trait_leadership' => 2,
                'trait_humanitarian' => 2, 'trait_precision' => 3,
                'family_group' => 'التربية والتعليم والإرشاد',
                'secondary_family_groups' => null,
            ],
            'الفيزياء وأساليب تدريسها' => [
                'trait_analytical' => 3, 'trait_technical' => 1, 'trait_creative' => 2,
                'trait_practical' => 3, 'trait_communicative' => 3, 'trait_leadership' => 2,
                'trait_humanitarian' => 2, 'trait_precision' => 3,
                'family_group' => 'التربية والتعليم والإرشاد',
                'secondary_family_groups' => null,
            ],
            'تعليم الأحياء' => [
                'trait_analytical' => 3, 'trait_technical' => 1, 'trait_creative' => 2,
                'trait_practical' => 3, 'trait_communicative' => 3, 'trait_leadership' => 2,
                'trait_humanitarian' => 3, 'trait_precision' => 3,
                'family_group' => 'التربية والتعليم والإرشاد',
                'secondary_family_groups' => null,
            ],
            'الأحياء وأساليب تدريسها' => [
                'trait_analytical' => 3, 'trait_technical' => 1, 'trait_creative' => 2,
                'trait_practical' => 3, 'trait_communicative' => 3, 'trait_leadership' => 2,
                'trait_humanitarian' => 3, 'trait_precision' => 3,
                'family_group' => 'التربية والتعليم والإرشاد',
                'secondary_family_groups' => null,
            ],
            'تعليم الاجتماعيات' => [
                'trait_analytical' => 2, 'trait_technical' => 1, 'trait_creative' => 2,
                'trait_practical' => 2, 'trait_communicative' => 3, 'trait_leadership' => 2,
                'trait_humanitarian' => 3, 'trait_precision' => 2,
                'family_group' => 'التربية والتعليم والإرشاد',
                'secondary_family_groups' => null,
            ],
            'التاريخ وأساليب تدريسه' => [
                'trait_analytical' => 3, 'trait_technical' => 1, 'trait_creative' => 2,
                'trait_practical' => 2, 'trait_communicative' => 3, 'trait_leadership' => 2,
                'trait_humanitarian' => 2, 'trait_precision' => 3,
                'family_group' => 'التربية والتعليم والإرشاد',
                'secondary_family_groups' => null,
            ],
            'الجغرافيا وأساليب تدريسها' => [
                'trait_analytical' => 3, 'trait_technical' => 1, 'trait_creative' => 2,
                'trait_practical' => 3, 'trait_communicative' => 3, 'trait_leadership' => 2,
                'trait_humanitarian' => 2, 'trait_precision' => 3,
                'family_group' => 'التربية والتعليم والإرشاد',
                'secondary_family_groups' => null,
            ],
            'تعليم التربية الإسلامية' => [
                'trait_analytical' => 2, 'trait_technical' => 1, 'trait_creative' => 2,
                'trait_practical' => 2, 'trait_communicative' => 3, 'trait_leadership' => 2,
                'trait_humanitarian' => 3, 'trait_precision' => 3,
                'family_group' => 'التربية والتعليم والإرشاد',
                'secondary_family_groups' => null,
            ],
            'الإرشاد النفسي والتوجيه التربوي' => [
                'trait_analytical' => 2, 'trait_technical' => 1, 'trait_creative' => 1,
                'trait_practical' => 2, 'trait_communicative' => 3, 'trait_leadership' => 2,
                'trait_humanitarian' => 3, 'trait_precision' => 2,
                'family_group' => 'التربية والتعليم والإرشاد',
                'secondary_family_groups' => null,
            ],
            'الإرشاد النفسي' => [
                'trait_analytical' => 2, 'trait_technical' => 1, 'trait_creative' => 1,
                'trait_practical' => 2, 'trait_communicative' => 3, 'trait_leadership' => 2,
                'trait_humanitarian' => 3, 'trait_precision' => 2,
                'family_group' => 'التربية والتعليم والإرشاد',
                'secondary_family_groups' => null,
            ],
            'علم النفس' => [ // من IUGaza
                'trait_analytical' => 2, 'trait_technical' => 1, 'trait_creative' => 1,
                'trait_practical' => 2, 'trait_communicative' => 3, 'trait_leadership' => 2,
                'trait_humanitarian' => 3, 'trait_precision' => 2,
                'family_group' => 'التربية والتعليم والإرشاد',
                'secondary_family_groups' => null,
            ],
            'تكنولوجيا وعلوم تطبيقية وأساليب تدريسها' => [
                'trait_analytical' => 3, 'trait_technical' => 3, 'trait_creative' => 2,
                'trait_practical' => 3, 'trait_communicative' => 3, 'trait_leadership' => 2,
                'trait_humanitarian' => 2, 'trait_precision' => 3,
                'family_group' => 'التربية والتعليم والإرشاد',
                'secondary_family_groups' => null,
            ],
            'الحاسوب وأساليب تدريسه' => [
                'trait_analytical' => 2, 'trait_technical' => 3, 'trait_creative' => 1,
                'trait_practical' => 2, 'trait_communicative' => 3, 'trait_leadership' => 2,
                'trait_humanitarian' => 2, 'trait_precision' => 2,
                'family_group' => 'التربية والتعليم والإرشاد',
                'secondary_family_groups' => json_encode(['الحوسبة والبرمجيات والذكاء الاصطناعي']),
            ],
            'تعليم الحاسوب' => [ // من IUGaza
                'trait_analytical' => 2, 'trait_technical' => 3, 'trait_creative' => 1,
                'trait_practical' => 2, 'trait_communicative' => 3, 'trait_leadership' => 2,
                'trait_humanitarian' => 2, 'trait_precision' => 2,
                'family_group' => 'التربية والتعليم والإرشاد',
                'secondary_family_groups' => json_encode(['الحوسبة والبرمجيات والذكاء الاصطناعي']),
            ],
            'دبلوم التأهيل التربوي' => [
                'trait_analytical' => 2, 'trait_technical' => 1, 'trait_creative' => 1,
                'trait_practical' => 2, 'trait_communicative' => 3, 'trait_leadership' => 2,
                'trait_humanitarian' => 3, 'trait_precision' => 2,
                'family_group' => 'التربية والتعليم والإرشاد',
                'secondary_family_groups' => null,
            ],
            'التربية الرياضية' => [
                'trait_analytical' => 2, 'trait_technical' => 1, 'trait_creative' => 2,
                'trait_practical' => 3, 'trait_communicative' => 3, 'trait_leadership' => 2,
                'trait_humanitarian' => 3, 'trait_precision' => 2,
                'family_group' => 'التربية والتعليم والإرشاد',
                'secondary_family_groups' => json_encode(['الرياضة والعلوم الحركية']),
            ],
            // من UCAS: "التربية الرياضية (دبلوم)"
            'التربية الرياضية (دبلوم)' => [
                'trait_analytical' => 2, 'trait_technical' => 1, 'trait_creative' => 2,
                'trait_practical' => 3, 'trait_communicative' => 3, 'trait_leadership' => 2,
                'trait_humanitarian' => 3, 'trait_precision' => 2,
                'family_group' => 'التربية والتعليم والإرشاد',
                'secondary_family_groups' => json_encode(['الرياضة والعلوم الحركية']),
            ],
            'التدريب الرياضي' => [
                'trait_analytical' => 2, 'trait_technical' => 1, 'trait_creative' => 2,
                'trait_practical' => 3, 'trait_communicative' => 3, 'trait_leadership' => 3,
                'trait_humanitarian' => 2, 'trait_precision' => 2,
                'family_group' => 'التربية والتعليم والإرشاد',
                'secondary_family_groups' => json_encode(['الرياضة والعلوم الحركية']),
            ],
            // من Alaqsa: "تعليم المرحلة الأساسية"
            'تعليم المرحلة الأساسية' => [
                'trait_analytical' => 2, 'trait_technical' => 1, 'trait_creative' => 2,
                'trait_practical' => 2, 'trait_communicative' => 3, 'trait_leadership' => 2,
                'trait_humanitarian' => 3, 'trait_precision' => 2,
                'family_group' => 'التربية والتعليم والإرشاد',
                'secondary_family_groups' => null,
            ],
            // من Alazhar: "معلم صف"
            'معلم صف' => [
                'trait_analytical' => 2, 'trait_technical' => 1, 'trait_creative' => 2,
                'trait_practical' => 2, 'trait_communicative' => 3, 'trait_leadership' => 2,
                'trait_humanitarian' => 3, 'trait_precision' => 2,
                'family_group' => 'التربية والتعليم والإرشاد',
                'secondary_family_groups' => null,
            ],
            // من Alazhar: "رياضيات (معلم ثانوي)"
            'رياضيات (معلم ثانوي)' => [
                'trait_analytical' => 3, 'trait_technical' => 1, 'trait_creative' => 1,
                'trait_practical' => 2, 'trait_communicative' => 3, 'trait_leadership' => 2,
                'trait_humanitarian' => 2, 'trait_precision' => 3,
                'family_group' => 'التربية والتعليم والإرشاد',
                'secondary_family_groups' => null,
            ],
            // من Alazhar: "إنجليزي (معلم ثانوي)"
            'إنجليزي (معلم ثانوي)' => [
                'trait_analytical' => 2, 'trait_technical' => 1, 'trait_creative' => 2,
                'trait_practical' => 2, 'trait_communicative' => 3, 'trait_leadership' => 2,
                'trait_humanitarian' => 2, 'trait_precision' => 2,
                'family_group' => 'التربية والتعليم والإرشاد',
                'secondary_family_groups' => null,
            ],

            // ----------------------------------------------------------------
            // العائلة 11: القانون والشريعة والدراسات الإسلامية
            // ----------------------------------------------------------------
            'القانون' => [
                'trait_analytical' => 3, 'trait_technical' => 1, 'trait_creative' => 1,
                'trait_practical' => 2, 'trait_communicative' => 3, 'trait_leadership' => 3,
                'trait_humanitarian' => 2, 'trait_precision' => 3,
                'family_group' => 'القانون والشريعة والدراسات الإسلامية',
                'secondary_family_groups' => null,
            ],
            'القانون المدني' => [
                'trait_analytical' => 3, 'trait_technical' => 1, 'trait_creative' => 1,
                'trait_practical' => 2, 'trait_communicative' => 3, 'trait_leadership' => 2,
                'trait_humanitarian' => 2, 'trait_precision' => 3,
                'family_group' => 'القانون والشريعة والدراسات الإسلامية',
                'secondary_family_groups' => null,
            ],
            'القانون الجنائي' => [
                'trait_analytical' => 3, 'trait_technical' => 1, 'trait_creative' => 1,
                'trait_practical' => 3, 'trait_communicative' => 3, 'trait_leadership' => 2,
                'trait_humanitarian' => 2, 'trait_precision' => 3,
                'family_group' => 'القانون والشريعة والدراسات الإسلامية',
                'secondary_family_groups' => null,
            ],
            'القانون الدولي' => [
                'trait_analytical' => 3, 'trait_technical' => 1, 'trait_creative' => 1,
                'trait_practical' => 2, 'trait_communicative' => 3, 'trait_leadership' => 3,
                'trait_humanitarian' => 2, 'trait_precision' => 3,
                'family_group' => 'القانون والشريعة والدراسات الإسلامية',
                'secondary_family_groups' => null,
            ],
            'مساعد قانوني' => [
                'trait_analytical' => 3, 'trait_technical' => 1, 'trait_creative' => 0,
                'trait_practical' => 3, 'trait_communicative' => 2, 'trait_leadership' => 1,
                'trait_humanitarian' => 1, 'trait_precision' => 3,
                'family_group' => 'القانون والشريعة والدراسات الإسلامية',
                'secondary_family_groups' => null,
            ],
            // من UCAS: "مساعد قانوني (دبلوم)"
            'مساعد قانوني (دبلوم)' => [
                'trait_analytical' => 3, 'trait_technical' => 1, 'trait_creative' => 0,
                'trait_practical' => 3, 'trait_communicative' => 2, 'trait_leadership' => 1,
                'trait_humanitarian' => 1, 'trait_precision' => 3,
                'family_group' => 'القانون والشريعة والدراسات الإسلامية',
                'secondary_family_groups' => null,
            ],
            'السكرتاريا القانونية' => [
                'trait_analytical' => 2, 'trait_technical' => 1, 'trait_creative' => 0,
                'trait_practical' => 3, 'trait_communicative' => 2, 'trait_leadership' => 1,
                'trait_humanitarian' => 1, 'trait_precision' => 3,
                'family_group' => 'القانون والشريعة والدراسات الإسلامية',
                'secondary_family_groups' => null,
            ],
            'سكرتاريا ودراسات قانونية' => [
                'trait_analytical' => 2, 'trait_technical' => 1, 'trait_creative' => 0,
                'trait_practical' => 3, 'trait_communicative' => 2, 'trait_leadership' => 1,
                'trait_humanitarian' => 1, 'trait_precision' => 3,
                'family_group' => 'القانون والشريعة والدراسات الإسلامية',
                'secondary_family_groups' => null,
            ],
            // من UCAS: "السكرتاريا والدراسات القانونية (دبلوم)"
            'السكرتاريا والدراسات القانونية (دبلوم)' => [
                'trait_analytical' => 2, 'trait_technical' => 1, 'trait_creative' => 0,
                'trait_practical' => 3, 'trait_communicative' => 2, 'trait_leadership' => 1,
                'trait_humanitarian' => 1, 'trait_precision' => 3,
                'family_group' => 'القانون والشريعة والدراسات الإسلامية',
                'secondary_family_groups' => null,
            ],
            'المحاكمة الشرعية والتحكيم' => [
                'trait_analytical' => 3, 'trait_technical' => 1, 'trait_creative' => 1,
                'trait_practical' => 2, 'trait_communicative' => 3, 'trait_leadership' => 3,
                'trait_humanitarian' => 3, 'trait_precision' => 3,
                'family_group' => 'القانون والشريعة والدراسات الإسلامية',
                'secondary_family_groups' => null,
            ],
            'الشريعة والقانون' => [
                'trait_analytical' => 3, 'trait_technical' => 1, 'trait_creative' => 1,
                'trait_practical' => 2, 'trait_communicative' => 3, 'trait_leadership' => 3,
                'trait_humanitarian' => 3, 'trait_precision' => 3,
                'family_group' => 'القانون والشريعة والدراسات الإسلامية',
                'secondary_family_groups' => null,
            ],
            'الشريعة الإسلامية' => [
                'trait_analytical' => 2, 'trait_technical' => 0, 'trait_creative' => 1,
                'trait_practical' => 2, 'trait_communicative' => 3, 'trait_leadership' => 2,
                'trait_humanitarian' => 3, 'trait_precision' => 3,
                'family_group' => 'القانون والشريعة والدراسات الإسلامية',
                'secondary_family_groups' => null,
            ],
            // من Alazhar: "الشريعة" (بدون إسلامية)
            'الشريعة' => [
                'trait_analytical' => 2, 'trait_technical' => 0, 'trait_creative' => 1,
                'trait_practical' => 2, 'trait_communicative' => 3, 'trait_leadership' => 2,
                'trait_humanitarian' => 3, 'trait_precision' => 3,
                'family_group' => 'القانون والشريعة والدراسات الإسلامية',
                'secondary_family_groups' => null,
            ],
            'الشريعة الإسلامية -- فتوى وتحكيم' => [
                'trait_analytical' => 3, 'trait_technical' => 0, 'trait_creative' => 1,
                'trait_practical' => 2, 'trait_communicative' => 3, 'trait_leadership' => 3,
                'trait_humanitarian' => 3, 'trait_precision' => 3,
                'family_group' => 'القانون والشريعة والدراسات الإسلامية',
                'secondary_family_groups' => null,
            ],
            // من IUGaza: "الشريعة الإسلامية (فرعي فتوى وتحكيم)"
            'الشريعة الإسلامية (فرعي فتوى وتحكيم)' => [
                'trait_analytical' => 3, 'trait_technical' => 0, 'trait_creative' => 1,
                'trait_practical' => 2, 'trait_communicative' => 3, 'trait_leadership' => 3,
                'trait_humanitarian' => 3, 'trait_precision' => 3,
                'family_group' => 'القانون والشريعة والدراسات الإسلامية',
                'secondary_family_groups' => null,
            ],
            'أصول الدين' => [
                'trait_analytical' => 2, 'trait_technical' => 0, 'trait_creative' => 1,
                'trait_practical' => 1, 'trait_communicative' => 3, 'trait_leadership' => 2,
                'trait_humanitarian' => 3, 'trait_precision' => 2,
                'family_group' => 'القانون والشريعة والدراسات الإسلامية',
                'secondary_family_groups' => null,
            ],
            // من IUGaza: "أصول الدين (عام)"
            'أصول الدين (عام)' => [
                'trait_analytical' => 2, 'trait_technical' => 0, 'trait_creative' => 1,
                'trait_practical' => 1, 'trait_communicative' => 3, 'trait_leadership' => 2,
                'trait_humanitarian' => 3, 'trait_precision' => 2,
                'family_group' => 'القانون والشريعة والدراسات الإسلامية',
                'secondary_family_groups' => null,
            ],
            'الدراسات الإسلامية' => [
                'trait_analytical' => 2, 'trait_technical' => 0, 'trait_creative' => 1,
                'trait_practical' => 1, 'trait_communicative' => 3, 'trait_leadership' => 2,
                'trait_humanitarian' => 3, 'trait_precision' => 2,
                'family_group' => 'القانون والشريعة والدراسات الإسلامية',
                'secondary_family_groups' => null,
            ],
            // من UCAS: "تأهيل دعاة ومحفظين (دبلوم)"
            'تأهيل دعاة ومحفظين (دبلوم)' => [
                'trait_analytical' => 2, 'trait_technical' => 0, 'trait_creative' => 1,
                'trait_practical' => 1, 'trait_communicative' => 3, 'trait_leadership' => 2,
                'trait_humanitarian' => 3, 'trait_precision' => 2,
                'family_group' => 'القانون والشريعة والدراسات الإسلامية',
                'secondary_family_groups' => null,
            ],

            // ----------------------------------------------------------------
            // العائلة 12: اللغات والآداب والعلوم الإنسانية والاجتماعية
            // ----------------------------------------------------------------
            'اللغة العربية' => [
                'trait_analytical' => 3, 'trait_technical' => 0, 'trait_creative' => 2,
                'trait_practical' => 1, 'trait_communicative' => 3, 'trait_leadership' => 1,
                'trait_humanitarian' => 2, 'trait_precision' => 3,
                'family_group' => 'اللغات والآداب والعلوم الإنسانية والاجتماعية',
                'secondary_family_groups' => null,
            ],
            'اللغة العربية وآدابها' => [
                'trait_analytical' => 3, 'trait_technical' => 0, 'trait_creative' => 3,
                'trait_practical' => 1, 'trait_communicative' => 3, 'trait_leadership' => 1,
                'trait_humanitarian' => 2, 'trait_precision' => 3,
                'family_group' => 'اللغات والآداب والعلوم الإنسانية والاجتماعية',
                'secondary_family_groups' => null,
            ],
            'اللغة العربية -- تدقيق لغوي' => [
                'trait_analytical' => 3, 'trait_technical' => 1, 'trait_creative' => 1,
                'trait_practical' => 2, 'trait_communicative' => 2, 'trait_leadership' => 0,
                'trait_humanitarian' => 1, 'trait_precision' => 3,
                'family_group' => 'اللغات والآداب والعلوم الإنسانية والاجتماعية',
                'secondary_family_groups' => null,
            ],
            'اللغة الإنجليزية' => [
                'trait_analytical' => 2, 'trait_technical' => 1, 'trait_creative' => 2,
                'trait_practical' => 1, 'trait_communicative' => 3, 'trait_leadership' => 1,
                'trait_humanitarian' => 2, 'trait_precision' => 2,
                'family_group' => 'اللغات والآداب والعلوم الإنسانية والاجتماعية',
                'secondary_family_groups' => null,
            ],
            'اللغة الإنجليزية وآدابها' => [
                'trait_analytical' => 2, 'trait_technical' => 0, 'trait_creative' => 3,
                'trait_practical' => 1, 'trait_communicative' => 3, 'trait_leadership' => 1,
                'trait_humanitarian' => 2, 'trait_precision' => 2,
                'family_group' => 'اللغات والآداب والعلوم الإنسانية والاجتماعية',
                'secondary_family_groups' => null,
            ],
            // من Alaqsa: "اللغة الإنجليزية وآدابها" (مكرر)
            // من Palestine: "اللغة الإنجليزية التطبيقية"
            'اللغة الإنجليزية التطبيقية' => [
                'trait_analytical' => 2, 'trait_technical' => 1, 'trait_creative' => 2,
                'trait_practical' => 2, 'trait_communicative' => 3, 'trait_leadership' => 1,
                'trait_humanitarian' => 2, 'trait_precision' => 2,
                'family_group' => 'اللغات والآداب والعلوم الإنسانية والاجتماعية',
                'secondary_family_groups' => null,
            ],
            'اللغة الإنجليزية -- ترجمة' => [
                'trait_analytical' => 3, 'trait_technical' => 1, 'trait_creative' => 2,
                'trait_practical' => 2, 'trait_communicative' => 3, 'trait_leadership' => 1,
                'trait_humanitarian' => 2, 'trait_precision' => 3,
                'family_group' => 'اللغات والآداب والعلوم الإنسانية والاجتماعية',
                'secondary_family_groups' => null,
            ],
            'اللغة الإنجليزية والترجمة' => [
                'trait_analytical' => 3, 'trait_technical' => 1, 'trait_creative' => 2,
                'trait_practical' => 2, 'trait_communicative' => 3, 'trait_leadership' => 1,
                'trait_humanitarian' => 2, 'trait_precision' => 3,
                'family_group' => 'اللغات والآداب والعلوم الإنسانية والاجتماعية',
                'secondary_family_groups' => null,
            ],
            'اللغة الفرنسية' => [
                'trait_analytical' => 2, 'trait_technical' => 0, 'trait_creative' => 2,
                'trait_practical' => 1, 'trait_communicative' => 3, 'trait_leadership' => 1,
                'trait_humanitarian' => 2, 'trait_precision' => 2,
                'family_group' => 'اللغات والآداب والعلوم الإنسانية والاجتماعية',
                'secondary_family_groups' => null,
            ],
            'التاريخ' => [
                'trait_analytical' => 3, 'trait_technical' => 0, 'trait_creative' => 2,
                'trait_practical' => 1, 'trait_communicative' => 2, 'trait_leadership' => 1,
                'trait_humanitarian' => 2, 'trait_precision' => 3,
                'family_group' => 'اللغات والآداب والعلوم الإنسانية والاجتماعية',
                'secondary_family_groups' => null,
            ],
            'التاريخ والآثار' => [
                'trait_analytical' => 3, 'trait_technical' => 1, 'trait_creative' => 2,
                'trait_practical' => 3, 'trait_communicative' => 2, 'trait_leadership' => 1,
                'trait_humanitarian' => 2, 'trait_precision' => 3,
                'family_group' => 'اللغات والآداب والعلوم الإنسانية والاجتماعية',
                'secondary_family_groups' => null,
            ],
            'التاريخ -- دراسات إسرائيلية' => [
                'trait_analytical' => 3, 'trait_technical' => 1, 'trait_creative' => 1,
                'trait_practical' => 1, 'trait_communicative' => 2, 'trait_leadership' => 2,
                'trait_humanitarian' => 2, 'trait_precision' => 3,
                'family_group' => 'اللغات والآداب والعلوم الإنسانية والاجتماعية',
                'secondary_family_groups' => null,
            ],
            'الجغرافيا' => [
                'trait_analytical' => 3, 'trait_technical' => 1, 'trait_creative' => 2,
                'trait_practical' => 2, 'trait_communicative' => 2, 'trait_leadership' => 1,
                'trait_humanitarian' => 2, 'trait_precision' => 3,
                'family_group' => 'اللغات والآداب والعلوم الإنسانية والاجتماعية',
                'secondary_family_groups' => null,
            ],
            'الجغرافيا -- نظم المعلومات الجغرافية' => [
                'trait_analytical' => 3, 'trait_technical' => 3, 'trait_creative' => 1,
                'trait_practical' => 3, 'trait_communicative' => 1, 'trait_leadership' => 0,
                'trait_humanitarian' => 1, 'trait_precision' => 3,
                'family_group' => 'اللغات والآداب والعلوم الإنسانية والاجتماعية',
                'secondary_family_groups' => json_encode(['الحوسبة والبرمجيات والذكاء الاصطناعي', 'العلوم والرياضيات والبحث العلمي']),
            ],
            // من UCAS: "نظم المعلومات الجغرافية (دبلوم)"
            'نظم المعلومات الجغرافية (دبلوم)' => [
                'trait_analytical' => 3, 'trait_technical' => 3, 'trait_creative' => 1,
                'trait_practical' => 3, 'trait_communicative' => 1, 'trait_leadership' => 0,
                'trait_humanitarian' => 1, 'trait_precision' => 3,
                'family_group' => 'اللغات والآداب والعلوم الإنسانية والاجتماعية',
                'secondary_family_groups' => json_encode(['الحوسبة والبرمجيات والذكاء الاصطناعي', 'العلوم والرياضيات والبحث العلمي']),
            ],
            // من UCAS: "نظم المعلومات الجغرافية التطبيقية (بكالوريوس)"
            'نظم المعلومات الجغرافية التطبيقية (بكالوريوس)' => [
                'trait_analytical' => 3, 'trait_technical' => 3, 'trait_creative' => 1,
                'trait_practical' => 3, 'trait_communicative' => 1, 'trait_leadership' => 0,
                'trait_humanitarian' => 1, 'trait_precision' => 3,
                'family_group' => 'اللغات والآداب والعلوم الإنسانية والاجتماعية',
                'secondary_family_groups' => json_encode(['الحوسبة والبرمجيات والذكاء الاصطناعي', 'العلوم والرياضيات والبحث العلمي']),
            ],
            // من IUGaza: "الجغرافيا (نظم معلومات جغرافية)"
            'الجغرافيا (نظم معلومات جغرافية)' => [
                'trait_analytical' => 3, 'trait_technical' => 3, 'trait_creative' => 1,
                'trait_practical' => 3, 'trait_communicative' => 1, 'trait_leadership' => 0,
                'trait_humanitarian' => 1, 'trait_precision' => 3,
                'family_group' => 'اللغات والآداب والعلوم الإنسانية والاجتماعية',
                'secondary_family_groups' => json_encode(['الحوسبة والبرمجيات والذكاء الاصطناعي', 'العلوم والرياضيات والبحث العلمي']),
            ],
            'علم الاجتماع والخدمة الاجتماعية' => [
                'trait_analytical' => 2, 'trait_technical' => 0, 'trait_creative' => 1,
                'trait_practical' => 2, 'trait_communicative' => 3, 'trait_leadership' => 2,
                'trait_humanitarian' => 3, 'trait_precision' => 2,
                'family_group' => 'اللغات والآداب والعلوم الإنسانية والاجتماعية',
                'secondary_family_groups' => null,
            ],
            // من Alaqsa: "علم الاجتماع"
            'علم الاجتماع' => [
                'trait_analytical' => 2, 'trait_technical' => 0, 'trait_creative' => 1,
                'trait_practical' => 2, 'trait_communicative' => 3, 'trait_leadership' => 2,
                'trait_humanitarian' => 3, 'trait_precision' => 2,
                'family_group' => 'اللغات والآداب والعلوم الإنسانية والاجتماعية',
                'secondary_family_groups' => null,
            ],
            'الخدمة الاجتماعية' => [
                'trait_analytical' => 2, 'trait_technical' => 0, 'trait_creative' => 1,
                'trait_practical' => 3, 'trait_communicative' => 3, 'trait_leadership' => 2,
                'trait_humanitarian' => 3, 'trait_precision' => 2,
                'family_group' => 'اللغات والآداب والعلوم الإنسانية والاجتماعية',
                'secondary_family_groups' => null,
            ],
            // من UCAS: "الخدمة الاجتماعية (دبلوم)"
            'الخدمة الاجتماعية (دبلوم)' => [
                'trait_analytical' => 2, 'trait_technical' => 0, 'trait_creative' => 1,
                'trait_practical' => 3, 'trait_communicative' => 3, 'trait_leadership' => 2,
                'trait_humanitarian' => 3, 'trait_precision' => 2,
                'family_group' => 'اللغات والآداب والعلوم الإنسانية والاجتماعية',
                'secondary_family_groups' => null,
            ],
            // من Alaqsa: "علم الاجتماع والخدمة الاجتماعية" (مكرر مع السابق)

            // ----------------------------------------------------------------
            // العائلة 13: الرياضة والعلوم الحركية (موجود ضمن التربية)
            // ----------------------------------------------------------------
            // تم تضمين التربية الرياضية والتدريب الرياضي في العائلة 10 مع إشارة ثانوية.
        ];

        // ===================================================================
        // تحديث التخصصات الموجودة فقط، مع تخطي غير الموجود
        // ===================================================================
        $updated = 0;
        $missing = [];

        foreach ($majors as $title => $data) {
            $exists = DB::table('majors')->where('title', $title)->exists();
            if ($exists) {
                DB::table('majors')->where('title', $title)->update($data);
                $updated++;
            } else {
                $missing[] = $title;
            }
        }

        if ($updated) {
            $this->command->info("✅ تم تحديث بيانات {$updated} تخصص بنجاح.");
        }

        if (!empty($missing)) {
            $this->command->warn("⚠️ التخصصات التالية غير موجودة وتم تخطيها: " . implode(', ', array_slice($missing, 0, 10)) . (count($missing) > 10 ? ' ... وغيرها' : ''));
        }
    }
}
