<?php

namespace App\Http\Controllers;

use Illuminate\Support\Facades\Auth;
use App\Models\RecommendationResult;
use App\Models\StudentSurveyResponse;
use App\Models\SurveyQuestionOption;

class StudentProfileController extends Controller
{
    private const DIMENSION_MAP = [
        'A'   => 'analytical',
        'T'   => 'technical',
        'C'   => 'creative',
        'P'   => 'practical',
        'Com' => 'communicative',
        'L'   => 'leadership',
        'H'   => 'humanitarian',
        'Pr'  => 'precision',
    ];

    public function show()
    {
        $user = Auth::user()->load([
            'profile.highSchoolBranch',
            'profile.currentUniversity',
            'profile.currentMajor',
            'skills',
        ]);

        $hasCompletedQuiz = RecommendationResult::where('user_id', $user->id)->exists() 
            || StudentSurveyResponse::where('user_id', $user->id)->exists();

        $recommendationResults = RecommendationResult::with('major')
            ->where('user_id', $user->id)
            ->orderBy('match_percentage', 'desc')
            ->take(3)
            ->get();

        $rankLabels = ['الأول', 'الثاني', 'الثالث'];
        $bgClasses  = ['bg-cs', 'bg-se', 'bg-cyber'];

        $suggestedSpecializations = [];
        foreach ($recommendationResults as $index => $res) {
            $major = $res->major;
            if (!$major) continue;

            $suggestedSpecializations[] = [
                'id'               => $res->id,
                'major_id'         => $major->id,
                'rank'             => $rankLabels[$index] ?? ('رقم ' . ($index + 1)),
                'bg_class'         => $bgClasses[$index % 3],
                'title'            => $major->title,
                'description'      => $major->description ?: 'البرمجة، الذكاء الاصطناعي، تحليل البيانات، وتطوير الأنظمة الذكية.',
                'match_percentage' => (float) $res->match_percentage,
                'min_score'        => (float) $major->min_high_school_score,
                'credit_hour_fee'  => (float) $major->credit_hour_fee,
                'detail_url'       => route('majors.show', $major->id),
            ];
        }

        if (empty($suggestedSpecializations)) {
            $suggestedSpecializations = [
                [
                    'id'               => null,
                    'major_id'         => null,
                    'rank'             => 'الأول',
                    'bg_class'         => 'bg-cs',
                    'title'            => 'هندسة البرمجيات',
                    'description'      => 'تصميم وتطوير البرمجيات، إدارة المشاريع التقنية، وهندسة النظم.',
                    'match_percentage' => 95,
                    'detail_url'       => url('/universities'),
                ],
                [
                    'id'               => null,
                    'major_id'         => null,
                    'rank'             => 'الثاني',
                    'bg_class'         => 'bg-se',
                    'title'            => 'علوم الحاسوب والذكاء الاصطناعي',
                    'description'      => 'البرمجة، الذكاء الاصطناعي، تحليل البيانات، وتطوير الأنظمة الذكية.',
                    'match_percentage' => 92,
                    'detail_url'       => url('/universities'),
                ],
                [
                    'id'               => null,
                    'major_id'         => null,
                    'rank'             => 'الثالث',
                    'bg_class'         => 'bg-cyber',
                    'title'            => 'الأمن السيبراني والتحري الرقمي',
                    'description'      => 'حماية الأنظمة والشبكات، تحليل المخاطر، والتحقيق الرقمي.',
                    'match_percentage' => 88,
                    'detail_url'       => url('/universities'),
                ],
            ];
        }

        $evaluationDimensions = $this->calculateSixDimensions($user->id, $hasCompletedQuiz);
        // جلب كل المهارات لتسريع عملية البحث بالفرونت إند (بدون الحاجة لـ AJAX مع كل حرف)
        // استخدام whereRaw لتفادي مشكلة توافق الأنواع (Boolean = Integer) في PostgreSQL
        $allSkills = \App\Models\Skill::whereRaw('is_active = true')->select('id', 'name')->get();

        return view('student.profile', compact('user', 'suggestedSpecializations', 'evaluationDimensions', 'hasCompletedQuiz', 'allSkills'));
    }

    private function calculateSixDimensions(int $userId, bool $hasCompletedQuiz): array
    {
        $dimensions = [
            'analytical'    => ['name' => 'البعد المنطقي والرياضي (Analytical)', 'percentage' => 90, 'color' => 'mint', 'desc' => 'قدرة استثنائية في الربط بين المعادلات الحسابية المتقدمة واستخراج الأنماط العددية والمعادلات الهندسية المعقدة.'],
            'technical'     => ['name' => 'البعد التقني والتكنولوجي (Technical)', 'percentage' => 85, 'color' => 'blue', 'desc' => 'استيعاب سريع للأنظمة الرقمية، لغات البرمجة، وبناء وتعديل قواعد البيانات وتفكيك المشكلات المنطقية للنظم البرمجية.'],
            'creative'      => ['name' => 'البعد الإبداعي والابتكاري (Creative)', 'percentage' => 78, 'color' => 'cyan', 'desc' => 'مرونة عالية وتفكير مرن في توليد حلول غير نمطية وتصميم تجارب مستخدم متميزة وتخيل تصاميم برمجية تفاعلية جديدة.'],
            'practical'     => ['name' => 'البعد العملي والتطبيقي (Practical)', 'percentage' => 70, 'color' => 'sky', 'desc' => 'إمكانية تحويل المفاهيم النظرية إلى نماذج محاكاة ومشاريع عملية واقعية، واستعداد لاختبار أدوات الذكاء الاصطناعي.'],
            'communicative' => ['name' => 'البعد التواصلي والاجتماعي (Communication)', 'percentage' => 60, 'color' => 'amber', 'desc' => 'مستوى مقبول في العرض والتقديم ومشاركة الأفكار ومناقشتها ضمن فرق العمل وتنسيق المهام مع الزملاء بفاعلية.'],
            'leadership'    => ['name' => 'البعد القيادي واتخاذ القرار (Leadership)', 'percentage' => 55, 'color' => 'purple', 'desc' => 'إمكانات فردية واعدة قابلة للتطوير والممارسة في تنظيم الوقت وإدارة الأولويات وتوجيه الجهود نحو الأهداف الأكاديمية المرسومة.'],
        ];

        if (!$hasCompletedQuiz) {
            return $dimensions;
        }

        $responses = StudentSurveyResponse::where('user_id', $userId)
            ->select('id', 'question_id', 'selected_option_id')
            ->with('selectedOption:id,option_value')
            ->get();

        if ($responses->isEmpty()) {
            return $dimensions;
        }

        $studentPoints = [];
        $questionIds = $responses->pluck('question_id')->unique()->values()->all();

        foreach ($responses as $resp) {
            if (!$resp->selectedOption || empty($resp->selectedOption->option_value)) {
                continue;
            }

            $weights = json_decode($resp->selectedOption->option_value, true);
            if (!is_array($weights)) {
                continue;
            }

            foreach ($weights as $dimCode => $score) {
                $dimName = self::DIMENSION_MAP[$dimCode] ?? strtolower($dimCode);
                $studentPoints[$dimName] = ($studentPoints[$dimName] ?? 0) + (float) $score;
            }
        }

        $maxPoints = [];
        if (!empty($questionIds)) {
            $options = SurveyQuestionOption::whereIn('question_id', $questionIds)
                ->select('question_id', 'option_value')
                ->get()
                ->groupBy('question_id');

            foreach ($options as $qId => $qOptions) {
                $qMax = [];
                foreach ($qOptions as $opt) {
                    $w = json_decode($opt->option_value, true);
                    if (is_array($w)) {
                        foreach ($w as $dimCode => $val) {
                            $dimName = self::DIMENSION_MAP[$dimCode] ?? strtolower($dimCode);
                            $qMax[$dimName] = max($qMax[$dimName] ?? 0, (float) $val);
                        }
                    }
                }
                foreach ($qMax as $dimName => $val) {
                    $maxPoints[$dimName] = ($maxPoints[$dimName] ?? 0) + $val;
                }
            }
        }

        foreach ($dimensions as $key => &$dim) {
            $earned = $studentPoints[$key] ?? 0;
            $max    = $maxPoints[$key] ?? 0;
            if ($max > 0) {
                $pct = round(($earned / $max) * 100);
                $dim['percentage'] = (int) min(100, max(25, $pct));
            }
        }

        return $dimensions;
    }

    public function searchSkills(\Illuminate\Http\Request $request)
    {
        $query = $request->get('q', '');
        
        $skills = \App\Models\Skill::where('is_active', true)
            ->when($query, function($q) use ($query) {
                $q->where('name', 'like', '%' . $query . '%');
            })
            ->limit(10)
            ->get(['id', 'name']);
            
        return response()->json($skills);
    }

    public function attachSkill(\Illuminate\Http\Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
        ]);

        $user = Auth::user();
        
        // Find or create the skill
        $skill = \App\Models\Skill::firstOrCreate(
            ['name' => $request->name]
        );

        // Attach if not already attached
        if (!$user->skills()->where('skill_id', $skill->id)->exists()) {
            $user->skills()->attach($skill->id);
        }

        return response()->json([
            'status' => 'success',
            'skill' => $skill
        ]);
    }

    public function detachSkill(\Illuminate\Http\Request $request)
    {
        $request->validate([
            'id' => 'required|integer',
        ]);

        $user = Auth::user();
        $user->skills()->detach($request->id);

        return response()->json(['status' => 'success']);
    }
}
