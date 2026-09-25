<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Carbon\Carbon;

class AlaqsaUniversitySeeder extends Seeder
{
    public function run(): void
    {
        $now = Carbon::now();
        $universityId = 4; // معرف جامعة الأقصى

        // التحقق من وجود الجامعة
        if (!DB::table('universities')->where('id', $universityId)->exists()) {
            $this->command->error('جامعة الأقصى غير موجودة. أدخلها أولاً بمعرف 4.');
            return;
        }

        // ============== 1) إدخال الكليات (Faculties) ==============
        $faculties = [
            ['university_id' => $universityId, 'name' => 'كلية الآداب والعلوم الإنسانية', 'description' => 'اللغات، التاريخ، الجغرافيا، علم الاجتماع والخدمة الاجتماعية.', 'email' => null],
            ['university_id' => $universityId, 'name' => 'كلية الإعلام', 'description' => 'تخصصات الإعلام والعلاقات العامة.', 'email' => null],
            ['university_id' => $universityId, 'name' => 'كلية التربية', 'description' => 'إعداد المعلمين والمرشدين في مختلف التخصصات.', 'email' => null],
            ['university_id' => $universityId, 'name' => 'كلية الإدارة والتمويل', 'description' => 'إدارة الأعمال، المحاسبة، والعلوم الإدارية.', 'email' => null],
            ['university_id' => $universityId, 'name' => 'كلية الحاسبات وتكنولوجيا المعلومات', 'description' => 'علوم الحاسوب، الشبكات، وتكنولوجيا المعلومات.', 'email' => null],
            ['university_id' => $universityId, 'name' => 'كلية العلوم التطبيقية', 'description' => 'الرياضيات، الفيزياء، الكيمياء، الأحياء.', 'email' => null],
            ['university_id' => $universityId, 'name' => 'كلية العلوم الطبية', 'description' => 'التمريض والعلوم الطبية المخبرية.', 'email' => null],
            ['university_id' => $universityId, 'name' => 'كلية الفنون الجميلة', 'description' => 'الفنون التشكيلية، الديكور، التصميم الجرافيكي.', 'email' => null],
            ['university_id' => $universityId, 'name' => 'كلية التربية البدنية والرياضة', 'description' => 'التربية الرياضية.', 'email' => null],
        ];

        foreach ($faculties as $faculty) {
            if (!DB::table('faculties')->where('university_id', $universityId)->where('name', $faculty['name'])->exists()) {
                DB::table('faculties')->insert(array_merge($faculty, ['created_at' => $now, 'updated_at' => $now]));
            }
        }

        $facultyIds = DB::table('faculties')->where('university_id', $universityId)->pluck('id', 'name');

        // ============== 2) إنشاء عمادة لكل كلية + عمادات عامة ==============
        foreach ($facultyIds as $facultyName => $facultyId) {
            $deanshipName = 'عمادة ' . $facultyName;
            if (!DB::table('deanships')->where('university_id', $universityId)->where('name', $deanshipName)->exists()) {
                DB::table('deanships')->insert([
                    'university_id' => $universityId,
                    'faculty_id' => $facultyId,
                    'name' => $deanshipName,
                    'description' => 'العمادة الرئيسية لكلية ' . $facultyName,
                    'created_at' => $now,
                    'updated_at' => $now,
                ]);
            }
        }

        // إضافة العمادات العامة (الإدارية)
        foreach (['عمادة القبول والتسجيل', 'عمادة شؤون الطلبة', 'عمادة الدراسات العليا', 'عمادة خدمة المجتمع والتعليم المستمر'] as $name) {
            if (!DB::table('deanships')->where('university_id', $universityId)->where('name', $name)->exists()) {
                DB::table('deanships')->insert([
                    'university_id' => $universityId, 'faculty_id' => null,
                    'name' => $name, 'description' => null,
                    'created_at' => $now, 'updated_at' => $now,
                ]);
            }
        }

        $deanshipIds = DB::table('deanships')->where('university_id', $universityId)->pluck('id', 'name');

        // ============== 3) إدخال التخصصات (Majors) ==============
        // [التخصص، معدل القبول، سعر الساعة، عدد الساعات، الوصف] - البيانات من الصورة الرسمية [citation:10]
        $majorsData = [
            'عمادة كلية الآداب والعلوم الإنسانية' => [
                ['اللغة العربية وآدابها', 65.00, 10.00, 132, 'بكالوريوس لغة عربية (معدل: 65%)'],
                ['اللغة الإنجليزية وآدابها', 65.00, 10.00, 132, 'بكالوريوس لغة إنجليزية (معدل: 65%)'],
                ['التاريخ', 65.00, 10.00, 132, 'بكالوريوس تاريخ (معدل: 65%)'],
                ['الجغرافيا', 65.00, 10.00, 132, 'بكالوريوس جغرافيا (معدل: 65%)'],
                ['علم الاجتماع', 65.00, 10.00, 132, 'بكالوريوس علم اجتماع (معدل: 65%)'],
                ['علم الاجتماع والخدمة الاجتماعية', 65.00, 10.00, 132, 'بكالوريوس خدمة اجتماعية (معدل: 65%)'],
                ['اللغة الفرنسية', 65.00, 10.00, 132, 'بكالوريوس لغة فرنسية (معدل: 65%)'],
            ],

            'عمادة كلية الإعلام' => [
                ['العلاقات العامة', 65.00, 12.00, 132, 'بكالوريوس علاقات عامة (معدل: 65%)'],
            ],

            'عمادة كلية التربية' => [
                ['تعليم المرحلة الأساسية', 65.00, 12.00, 132, 'بكالوريوس معلم صف (معدل: 65%)'],
                ['تعليم اللغة العربية والتربية الإسلامية', 65.00, 12.00, 132, 'بكالوريوس تعليم لغة عربية (معدل: 65%)'],
                ['تعليم اللغة الإنجليزية', 65.00, 12.00, 132, 'بكالوريوس تعليم إنجليزي (معدل: 65%)'],
                ['تعليم الرياضيات', 65.00, 12.00, 132, 'بكالوريوس تعليم رياضيات (معدل: 65%)'],
                ['تعليم العلوم', 65.00, 12.00, 132, 'بكالوريوس تعليم علوم (معدل: 65%)'],
                ['الإرشاد النفسي', 65.00, 12.00, 132, 'بكالوريوس إرشاد نفسي (معدل: 65%)'],
            ],

            'عمادة كلية الإدارة والتمويل' => [
                ['إدارة الأعمال', 65.00, 13.00, 132, 'بكالوريوس إدارة أعمال (معدل: 65%)'],
                ['المحاسبة', 65.00, 13.00, 132, 'بكالوريوس محاسبة (معدل: 65%)'],
                ['النظم الإدارية والتجارية المعاصرة', 65.00, 13.00, 132, 'بكالوريوس نظم إدارية (معدل: 65%)'],
            ],

            'عمادة كلية الحاسبات وتكنولوجيا المعلومات' => [
                ['علم الحاسوب', 65.00, 15.00, 132, 'بكالوريوس علم حاسوب (معدل: 65%)'],
                ['تكنولوجيا الشبكات والهواتف النقالة', 65.00, 15.00, 132, 'بكالوريوس شبكات (معدل: 65%)'],
                ['تكنولوجيا المعلومات التطبيقية', 65.00, 15.00, 132, 'بكالوريوس تكنولوجيا معلومات (معدل: 65%)'],
            ],

            'عمادة كلية العلوم التطبيقية' => [
                ['الرياضيات', 65.00, 12.00, 132, 'بكالوريوس رياضيات (معدل: 65%)'],
                ['الفيزياء', 65.00, 12.00, 132, 'بكالوريوس فيزياء (معدل: 65%)'],
                ['الكيمياء', 65.00, 12.00, 132, 'بكالوريوس كيمياء (معدل: 65%)'],
                ['الأحياء', 65.00, 12.00, 132, 'بكالوريوس أحياء (معدل: 65%)'],
            ],

            'عمادة كلية العلوم الطبية' => [
                ['التمريض', 80.00, 25.00, 132, 'بكالوريوس تمريض (معدل: 80% علمي / 80% أدبي)'],
                ['العلوم الطبية المخبرية', 80.00, 25.00, 132, 'بكالوريوس علوم مخبرية (معدل: 80% علمي / 75% أدبي)'],
            ],

            'عمادة كلية الفنون الجميلة' => [
                ['التربية الفنية', 60.00, 12.00, 132, 'بكالوريوس تربية فنية (معدل: 60%)'],
                ['الديكور والتصميم الداخلي', 65.00, 12.00, 132, 'بكالوريوس ديكور داخلي (معدل: 65%)'],
                ['الفنون التشكيلية/ التصميم الجرافيكي', 65.00, 12.00, 132, 'بكالوريوس جرافيك (معدل: 65%)'],
            ],

            'عمادة كلية التربية البدنية والرياضة' => [
                ['التربية الرياضية', 60.00, 12.00, 132, 'بكالوريوس تربية رياضية (معدل: 60%)'],
            ],
        ];

        $insertedCount = 0;

        foreach ($majorsData as $deanshipName => $majors) {
            if (!isset($deanshipIds[$deanshipName])) {
                $this->command->warn("العمادة '$deanshipName' غير موجودة، تم تخطي تخصصاتها.");
                continue;
            }

            $deanshipId = $deanshipIds[$deanshipName];

            foreach ($majors as [$title, $minScore, $fee, $totalHours, $description]) {
                $exists = DB::table('majors')
                    ->where('deanship_id', $deanshipId)
                    ->where('title', $title)
                    ->exists();

                if (!$exists) {
                    DB::table('majors')->insert([
                        'faculty_id'             => null,
                        'deanship_id'            => $deanshipId,
                        'title'                  => $title,
                        'cover_image'            => null,
                        'video_url'              => null,
                        'study_plan_image'       => null,
                        'study_plan_file_url'    => null,
                        'min_high_school_score'  => $minScore,
                        'credit_hour_fee'        => $fee,
                        'total_credit_hours'     => $totalHours,
                        'description'            => $description,
                        'career_opportunities'   => null,
                        'created_at'             => $now,
                        'updated_at'             => $now,
                    ]);
                    $insertedCount++;
                }
            }
        }

        $this->command->info("تم إدخال كليات وعمادات وتخصصات جامعة الأقصى بنجاح. عدد التخصصات المُضافة: {$insertedCount}");
    }
}
