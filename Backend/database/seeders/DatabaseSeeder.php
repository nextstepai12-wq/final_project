<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // User::factory(10)->create();

        $this->call([
            HighSchoolBranchSeeder::class,
            UniversitySeeder::class,
            DeanshipSeeder::class,
            UcasMajorsSeeder::class,
            IugazaUnivStructureSeeder::class,
            PalestineUniversitySeeder::class,
            ComprehensiveSurveyQuestionsSeeder::class,
            
            // --- القديمة التي تم استبدالها (لا تفعلها مجددا) ---
            // ComprehensiveMajorProfileSeeder::class,
            // MajorHighSchoolBranchSeeder::class,

            // --- السيدرز النهائية الجديدة المستخرجة من البيانات المثالية ---
            FinalMajorsUpdateSeeder::class,
            FinalPsychometricProfilesSeeder::class,
            FinalMajorBranchesSeeder::class,
        ]);
    }
}
