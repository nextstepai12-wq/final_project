<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class SkillSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $skills = [
            'برمجة جافا (Java)', 'تطوير تطبيقات أندرويد', 'تطوير تطبيقات iOS', 
            'تحليل البيانات (Data Analysis)', 'تعلم الآلة (Machine Learning)', 
            'هندسة البيانات (Data Engineering)', 'الحوسبة السحابية (Cloud Computing)', 
            'إدارة قواعد البيانات (SQL)', 'التسويق الرقمي (Digital Marketing)', 
            'إدارة المشاريع (Agile/Scrum)', 'التصميم الجرافيكي', 
            'الطباعة ثلاثية الأبعاد', 'الروبوتات (Robotics)'
        ];

        foreach ($skills as $skill) {
            \App\Models\Skill::firstOrCreate(['name' => $skill]);
        }
    }
}
