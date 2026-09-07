<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Carbon\Carbon;

class PalestineUniversitySeeder extends Seeder
{
    public function run(): void
    {
        $now = Carbon::now();
        $universityId = 2; // تأكد من أن معرف الجامعة هو 2 في قاعدة بياناتك

        if (!DB::table('universities')->where('id', $universityId)->exists()) {
            $this->command->error('جامعة فلسطين الأهلية غير موجودة بالمعرف 2. يرجى إضافتها أولاً.');
            return;
        }

        // ============================================================
        // 1) إدخال الكليات (7 كليات)
        // ============================================================
        $faculties = [
            ['university_id' => $universityId, 'name' => 'كلية الهندسة والذكاء الاصطناعي', 'description' => 'تخصصات الهندسة والذكاء الاصطناعي.', 'email' => 'eng@paluniv.edu.ps'],
            ['university_id' => $universityId, 'name' => 'كلية تكنولوجيا المعلومات', 'description' => 'تخصصات الحاسوب والأمن السيبراني.', 'email' => 'it@paluniv.edu.ps'],
            ['university_id' => $universityId, 'name' => 'كلية إدارة المال والأعمال', 'description' => 'إدارة الأعمال والمحاسبة والتسويق.', 'email' => 'business@paluniv.edu.ps'],
            ['university_id' => $universityId, 'name' => 'كلية العلوم الرقمية', 'description' => 'الإعلام الرقمي وصناعة المحتوى.', 'email' => 'digital@paluniv.edu.ps'],
            ['university_id' => $universityId, 'name' => 'كلية القانون', 'description' => 'القانون والعلوم القانونية.', 'email' => 'law@paluniv.edu.ps'],
            ['university_id' => $universityId, 'name' => 'كلية العلوم الطبية والصحية', 'description' => 'التمريض والعلوم الصحية المساندة.', 'email' => 'health@paluniv.edu.ps'],
            ['university_id' => $universityId, 'name' => 'كلية العلوم الإنسانية والتربوية', 'description' => 'اللغات والتربية الخاصة.', 'email' => 'edu@paluniv.edu.ps'],
        ];

        foreach ($faculties as $faculty) {
            if (!DB::table('faculties')->where('university_id', $universityId)->where('name', $faculty['name'])->exists()) {
                DB::table('faculties')->insert(array_merge($faculty, ['created_at' => $now, 'updated_at' => $now]));
            }
        }

        $facultyIds = DB::table('faculties')->where('university_id', $universityId)->pluck('id', 'name');

        // ============================================================
        // 2) إنشاء عمادة لكل كلية + العمادات العامة
        // ============================================================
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

        // عمادات عامة
        foreach (['عمادة القبول والتسجيل', 'عمادة شؤون الطلبة', 'عمادة الدراسات العليا', 'عمادة خدمة المجتمع والتعليم المستمر', 'عمادة التطوير الأكاديمي والجودة'] as $name) {
            if (!DB::table('deanships')->where('university_id', $universityId)->where('name', $name)->exists()) {
                DB::table('deanships')->insert([
                    'university_id' => $universityId,
                    'faculty_id' => null,
                    'name' => $name,
                    'description' => null,
                    'created_at' => $now,
                    'updated_at' => $now,
                ]);
            }
        }

        $deanshipIds = DB::table('deanships')->where('university_id', $universityId)->pluck('id', 'name');

        // ============================================================
        // 3) إدخال التخصصات (بكالوريوس)
        // ============================================================
        $majorsData = [
            'عمادة كلية الهندسة والذكاء الاصطناعي' => [
                ['هندسة الحاسوب', 65.00, 45.00, 160, 'بكالوريوس - هندسة حاسوب'],
                ['الهندسة المدنية', 65.00, 45.00, 160, 'بكالوريوس - هندسة مدنية'],
                ['الهندسة الكهربائية', 65.00, 45.00, 160, 'بكالوريوس - هندسة كهربائية'],
                ['الذكاء الاصطناعي', 65.00, 25.00, 133, 'بكالوريوس - ذكاء اصطناعي'],
            ],

            'عمادة كلية تكنولوجيا المعلومات' => [
                ['تكنولوجيا المعلومات', 65.00, 55.00, 132, 'بكالوريوس - تكنولوجيا معلومات'],
                ['الأمن السيبراني', 65.00, 55.00, 132, 'بكالوريوس - أمن سيبراني'],
                ['الوسائط المتعددة', 65.00, 55.00, 132, 'بكالوريوس - وسائط متعددة'],
            ],

            'عمادة كلية إدارة المال والأعمال' => [
                ['إدارة الأعمال', 65.00, 45.00, 132, 'بكالوريوس - إدارة أعمال'],
                ['المحاسبة', 65.00, 45.00, 132, 'بكالوريوس - محاسبة'],
                ['التسويق الإلكتروني', 65.00, 45.00, 132, 'بكالوريوس - تسويق إلكتروني'],
                ['التكنولوجيا المالية', 65.00, 45.00, 132, 'بكالوريوس - تكنولوجيا مالية'],
            ],

            'عمادة كلية العلوم الرقمية' => [
                ['صناعة المحتوى والإعلام الرقمي', 65.00, 40.00, 132, 'بكالوريوس - صناعة محتوى وإعلام رقمي'],
            ],

            'عمادة كلية القانون' => [
                ['القانون', 70.00, 30.00, 132, 'بكالوريوس - قانون'],
            ],

            'عمادة كلية العلوم الطبية والصحية' => [
                ['التمريض', 70.00, 27.00, 132, 'بكالوريوس - تمريض (70% علمي)'],
                ['التصوير الطبي', 65.00, 30.00, 132, 'بكالوريوس - تصوير طبي'],
                ['التغذية العلاجية', 65.00, 30.00, 132, 'بكالوريوس - تغذية علاجية'],
            ],

            'عمادة كلية العلوم الإنسانية والتربوية' => [
                ['اللغة الإنجليزية التطبيقية', 65.00, 30.00, 132, 'بكالوريوس - لغة إنجليزية تطبيقية'],
                ['التربية الخاصة', 65.00, 30.00, 132, 'بكالوريوس - تربية خاصة'],
            ],
        ];

        $insertedCount = 0;

        foreach ($majorsData as $deanshipName => $majors) {
            if (!isset($deanshipIds[$deanshipName])) {
                $this->command->warn("العمادة '$deanshipName' غير موجودة، تخطي تخصصاتها.");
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
                        'min_high_school_score'  => $minScore,
                        'credit_hour_fee'        => $fee,
                        'total_credit_hours'     => $totalHours,
                        'description'            => $description,
                        'created_at'             => $now,
                        'updated_at'             => $now,
                    ]);
                    $insertedCount++;
                }
            }
        }

        $this->command->info("تم إدخال كليات وعمادات وتخصصات جامعة فلسطين الأهلية بنجاح. عدد التخصصات المُضافة: {$insertedCount}");
    }
}
