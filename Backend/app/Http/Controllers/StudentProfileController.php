<?php

namespace App\Http\Controllers;

use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use App\Services\ProfilePayload;
class StudentProfileController extends Controller
{
    public function show()
    {
        $user = Auth::user();

        abort_unless($user, 401);

        // البيانات الأساسية والعلاقات الموجودة مسبقًا
        $user->load([
            'profile.highSchoolBranch',
            'profile.currentUniversity',
            'profile.currentMajor',
            'academicInterests',
        ]);

        $profile = $user->profile;
        $userId = $user->id;

        // المهارات ومستوى كل مهارة
        $skills = DB::table('student_skills')
            ->join(
                'skills',
                'student_skills.skill_id',
                '=',
                'skills.id'
            )
            ->where('student_skills.user_id', $userId)
            ->select([
                'skills.id',
                'skills.name',
                'skills.name_ar',
                'skills.name_en',
                'student_skills.skill_level',
                'student_skills.years_experience',
                'student_skills.verified',
            ])
            ->get();

        // الخبرات العملية والتدريبية
        $experiences = DB::table('student_experiences')
            ->where('user_id', $userId)
            ->orderByDesc('start_date')
            ->get();

        // المشاريع
        $projects = DB::table('student_projects')
            ->where('user_id', $userId)
            ->orderByDesc('created_at')
            ->get();

        // المهارات المرتبطة بكل مشروع
        $projectSkills = collect();

        if ($projects->isNotEmpty()) {
            $projectSkills = DB::table('student_project_skills')
                ->join(
                    'skills',
                    'student_project_skills.skill_id',
                    '=',
                    'skills.id'
                )
                ->whereIn(
                    'student_project_skills.project_id',
                    $projects->pluck('id')
                )
                ->select([
                    'student_project_skills.project_id',
                    'skills.id as skill_id',
                    'skills.name',
                    'skills.name_ar',
                    'skills.name_en',
                ])
                ->get()
                ->groupBy('project_id');
        }

        foreach ($projects as $project) {
            $project->skills = $projectSkills->get(
                $project->id,
                collect()
            );
        }

        // اللغات ومستوى إتقانها
        $languages = DB::table('student_languages')
            ->where('user_id', $userId)
            ->orderBy('id')
            ->get();

        // الوثائق المرفوعة
        $documents = DB::table('student_documents')
            ->where('user_id', $userId)
            ->orderByDesc('created_at')
            ->get();

        // تفضيلات العمل
        $workPreferences = DB::table('student_work_preferences')
            ->where('user_id', $userId)
            ->first();

        // المواقع المفضلة للعمل أو الدراسة
        $preferredLocations = DB::table('student_preferred_locations')
            ->where('user_id', $userId)
            ->orderBy('priority')
            ->get();

        // الأهداف المهنية والأدوار الوظيفية المستهدفة
        $careerGoals = DB::table('student_career_goals')
            ->leftJoin(
                'job_roles',
                'student_career_goals.job_role_id',
                '=',
                'job_roles.id'
            )
            ->where('student_career_goals.user_id', $userId)
            ->select([
                'student_career_goals.id',
                'student_career_goals.job_role_id',
                'student_career_goals.priority',
                'job_roles.name as job_role_name',
                'job_roles.category as job_role_category',
            ])
            ->orderBy('student_career_goals.priority')
            ->get();

        // أهداف المنح والاهتمامات البحثية
        $scholarshipGoals = DB::table('student_scholarship_goals')
            ->where('user_id', $userId)
            ->first();
  $profileData = ProfilePayload::forUser($userId);

        return view('student.profile', compact(
            'user',
            'profile',
            'skills',
            'experiences',
            'projects',
            'languages',
            'documents',
            'workPreferences',
            'preferredLocations',
            'careerGoals',
            'scholarshipGoals',
            'profileData'
        ));
    }
}
