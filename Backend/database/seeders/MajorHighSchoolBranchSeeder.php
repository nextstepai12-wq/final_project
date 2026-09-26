<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use App\Models\Major;
use App\Models\HighSchoolBranch;

class MajorHighSchoolBranchSeeder extends Seeder
{
    public function run(): void
    {
        // الفروع المعتمدة:
        // 1: علمي
        // 2: أدبي
        // 3: تجاري
        // 4: صناعي
        $branches = HighSchoolBranch::pluck('id', 'name')->toArray();

        $scientificId = $branches['علمي'] ?? 1;
        $literaryId   = $branches['أدبي'] ?? 2;
        $commercialId = $branches['تجاري'] ?? 3;
        $industrialId = $branches['صناعي'] ?? 4;

        $majors = Major::all();
        $pivotRecords = [];

        foreach ($majors as $major) {
            $title = $major->title;
            $familyCode = $major->family_code;
            $allowedBranchIds = [];

            // 1. التخصصات الطبية والصحية (الطب البشري، التمريض، الصيدلة، التحاليل...)
            if ($familyCode === 'F9' || str_contains($title, 'طب') || str_contains($title, 'تمريض') || str_contains($title, 'صيدل') || str_contains($title, 'علاج طبيعي')) {
                $allowedBranchIds = [$scientificId]; // علمي فقط
            }
            // 2. تخصصات الهندسة (هندسة الحاسوب، المدنية، الكهربائية، الميكانيكية، المعمارية، هندسة أمن سيبراني...)
            elseif ($familyCode === 'F7' || str_contains($title, 'هندسة')) {
                $allowedBranchIds = [$scientificId, $industrialId]; // علمي وصناعي
            }
            // 3. تخصصات العلوم الطبيعية والرياضيات البحتة (F8)
            elseif ($familyCode === 'F8') {
                $allowedBranchIds = [$scientificId]; // علمي
            }
            // 4. الحوسبة والبرمجيات والذكاء الاصطناعي والأمن السيبراني (F1, F2)
            elseif ($familyCode === 'F1' || $familyCode === 'F2' || str_contains($title, 'حاسوب') || str_contains($title, 'برمج') || str_contains($title, 'ذكاء اصطناعي') || str_contains($title, 'سيبران')) {
                // إذا كان يحمل اسم "هندسة" فقد تم التعامل معه أعلاه. باقي تخصصات تكنولوجيا المعلومات:
                if (str_contains($title, 'وسائط') || str_contains($title, 'تصميم') || str_contains($title, 'تكنولوجيا معلومات') || str_contains($title, 'دبلوم')) {
                    $allowedBranchIds = [$scientificId, $literaryId, $commercialId, $industrialId]; // جميع الفروع للدبلوم والوسائط
                } else {
                    $allowedBranchIds = [$scientificId, $industrialId, $commercialId];
                }
            }
            // 5. إدارة الأعمال، المالية، المحاسبة، والاقتصاد (F5, F6)
            elseif ($familyCode === 'F5' || $familyCode === 'F6' || str_contains($title, 'إدار') || str_contains($title, 'محاسب') || str_contains($title, 'تسويق') || str_contains($title, 'مالي')) {
                $allowedBranchIds = [$scientificId, $literaryId, $commercialId];
            }
            // 6. القانون والشريعة والدراسات الإسلامية (F11)
            elseif ($familyCode === 'F11' || str_contains($title, 'قانون') || str_contains($title, 'حقوق') || str_contains($title, 'شريع')) {
                $allowedBranchIds = [$scientificId, $literaryId, $commercialId];
            }
            // 7. اللغات والآداب والعلوم الإنسانية والتربية والإعلام والفنون والرياضة (F3, F4, F10, F12, F13)
            else {
                $allowedBranchIds = [$scientificId, $literaryId, $commercialId, $industrialId];
            }

            foreach (array_unique($allowedBranchIds) as $bId) {
                $pivotRecords[] = [
                    'major_id'              => $major->id,
                    'high_school_branch_id' => $bId,
                ];
            }
        }

        DB::table('major_high_school_branch')->delete();
        
        // إدراج البيانات على دفعات
        foreach (array_chunk($pivotRecords, 200) as $chunk) {
            DB::table('major_high_school_branch')->insertOrIgnore($chunk);
        }

        $this->command?->info("تم ربط " . count($pivotRecords) . " علاقة بين التخصصات وفروع الثانوية العامة بنجاح.");
    }
}
