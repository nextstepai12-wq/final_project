<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Carbon\Carbon;

class AlazharUniversitySeeder extends Seeder
{
    public function run(): void
    {
        $now = Carbon::now();
        $universityId = 3; // معرف جامعة الأزهر

        if (!DB::table('universities')->where('id', $universityId)->exists()) {
            $this->command->error('جامعة الأزهر غير موجودة. أدخلها أولاً بمعرف 3.');
            return;
        }

        // ============== 1) إدخال الكليات (Faculties) ==============
        $faculties = [
            ['university_id' => $universityId, 'name' => 'كلية أصول الدين', 'description' => 'تخصصات الشريعة والدراسات الإسلامية.', 'email' => null],
            ['university_id' => $universityId, 'name' => 'كلية الشريعة والقانون', 'description' => 'تخصصات الشريعة والقانون.', 'email' => null],
            ['university_id' => $universityId, 'name' => 'كلية الآداب', 'description' => 'اللغات والعلوم الإنسانية.', 'email' => null],
            ['university_id' => $universityId, 'name' => 'كلية التربية', 'description' => 'إعداد المعلمين والمربين.', 'email' => null],
            ['university_id' => $universityId, 'name' => 'كلية الاقتصاد والعلوم الإدارية', 'description' => 'إدارة الأعمال والمحاسبة.', 'email' => null],
            ['university_id' => $universityId, 'name' => 'كلية التمريض', 'description' => 'علوم التمريض.', 'email' => null],
            ['university_id' => $universityId, 'name' => 'كلية تكنولوجيا المعلومات', 'description' => 'علوم الحاسوب وتكنولوجيا المعلومات.', 'email' => null],
            ['university_id' => $universityId, 'name' => 'كلية العلوم', 'description' => 'العلوم الأساسية والفيزياء والكيمياء.', 'email' => null],
            ['university_id' => $universityId, 'name' => 'كلية الهندسة', 'description' => 'الهندسة وتكنولوجيا المعلومات.', 'email' => null],
            ['university_id' => $universityId, 'name' => 'كلية العلوم الصحية', 'description' => 'العلوم الصحية والتطبيقية.', 'email' => null],
            ['university_id' => $universityId, 'name' => 'كلية الطب', 'description' => 'الطب البشري.', 'email' => null],
            ['university_id' => $universityId, 'name' => 'كلية العلوم الطبية التطبيقية', 'description' => 'العلوم الطبية المساندة.', 'email' => null],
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

        foreach (['عمادة القبول والتسجيل', 'عمادة شؤون الطلبة'] as $name) {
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
        // [التخصص، معدل القبول، سعر الساعة، عدد الساعات، الوصف]
        $majorsData = [
            'عمادة كلية الطب' => [
                ['الطب البشري', 95.00, 100.00, 253, 'بكالوريوس طب بشري (معدل: 95% علمي / 96% إناث)'],
            ],

            'عمادة كلية العلوم' => [
                ['الفيزياء', 65.00, 25.00, 130, 'بكالوريوس فيزياء (معدل: 65%)'],
                ['الكيمياء', 65.00, 25.00, 130, 'بكالوريوس كيمياء'],
            ],

            'عمادة كلية الشريعة والقانون' => [
                ['الشريعة', 65.00, 18.00, 132, 'بكالوريوس شريعة (معدل: 65% جميع الفروع)'],
                ['القانون', 50.00, 18.00, 130, 'بكالوريوس قانون'],
            ],

            'عمادة كلية التربية' => [
                ['معلم صف', 65.00, 18.00, 132, 'بكالوريوس معلم صف (تعليم أساسي)'],
                ['رياضيات (معلم ثانوي)', 65.00, 20.00, 132, 'بكالوريوس تعليم رياضيات'],
                ['إنجليزي (معلم ثانوي)', 65.00, 18.00, 132, 'بكالوريوس تعليم لغة إنجليزية'],
            ],

            'عمادة كلية الهندسة' => [
                ['هندسة المساحة والجيوماتكس', 65.00, 28.00, 160, 'بكالوريوس هندسة مساحة (تخصص جديد معتمد)'],
            ],

            'عمادة كلية العلوم الطبية التطبيقية' => [
                ['التخدير والإنعاش', 65.00, 25.00, 130, 'بكالوريوس تخدير وإنعاش (برنامج معتمد)'],
            ],

            'عمادة كلية الاقتصاد والعلوم الإدارية' => [
                ['إدارة الأعمال', 50.00, 15.00, 132, 'بكالوريوس إدارة أعمال'],
                ['المحاسبة', 50.00, 15.00, 132, 'بكالوريوس محاسبة'],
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

        $this->command->info("تم إدخال كليات وعمادات وتخصصات جامعة الأزهر بنجاح. عدد التخصصات المُضافة: {$insertedCount}");
    }
}
