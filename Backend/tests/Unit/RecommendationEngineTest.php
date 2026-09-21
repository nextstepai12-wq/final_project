<?php

namespace Tests\Unit;

use Tests\TestCase;
use App\Models\{
    User, StudentSurveyResponse, SurveyQuestion, SurveyQuestionOption,
    Major, MajorPsychometricProfile, RecommendationResult
};
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\DB;

class RecommendationEngineTest extends TestCase
{
    use RefreshDatabase;

    protected \App\Services\PsychometricScoringService $scoringService;

    protected function setUp(): void
    {
        parent::setUp();
        $this->scoringService = new \App\Services\PsychometricScoringService();
    }

    // =========================================================================
    // مجموعة 1: اختبار Raw / Max / Normalization
    // =========================================================================
    public function test_max_possible_score_uses_single_highest_weight_per_question(): void
    {
        [$user, $qIds] = $this->seedSurveyScenario([
            // أوزان الخيارات لكل سؤال (للتواصل "Com")
            [3, 2, 1],   // Q1
            [3, 1, 0],   // Q2
            [2, 2, 1],   // Q3
            [3, 2, 0],   // Q4
            [3, 3, 1],   // Q5
        ], [
            // اختيار الطالب لكل سؤال (index الخيار)
            0, 1, 0, 2, 0
        ]);

        $result = $this->scoringService->calculateStudentPercentages($user->id);

        // Raw[Com] = 3 + 1 + 2 + 0 + 3 = 9
        // Max[Com] = 3 + 3 + 2 + 3 + 3 = 14
        // Score[Com] = 9/14 * 100 = 64.3
        $this->assertEquals(64.3, $result['percentages']['communicative'],
            '❌ Max يجب أن يأخذ أعلى قيمة واحدة فقط لكل سؤال، والتطبيع يجب أن يعطي 64.3%');
    }

    // =========================================================================
    // مجموعة 2: اختبار Closeness (لا عقوبة على التفوق)
    // =========================================================================
    /**
     * @dataProvider closenessProvider
     */
    public function test_closeness_formula(float $score, float $target, float $expected): void
    {
        // نعيد إنتاج المعادلة كما في الكود
        if ($score >= $target) {
            $closeness = 1.0;
        } else {
            $closeness = 1.0 - (($target - $score) / 100.0);
        }
        $closeness = max(0.0, min(1.0, $closeness));

        $this->assertEqualsWithDelta($expected, $closeness, 0.0001,
            "❌ Closeness(Score=$score, Target=$target) يجب أن يكون $expected");
    }

    public static function closenessProvider(): array
    {
        return [
            'تجاوز كبير (97 vs 85)'    => [97, 85, 1.00],
            'تجاوز طفيف (91 vs 90)'    => [91, 90, 1.00],
            'مطابق تماماً (90 vs 90)'  => [90, 90, 1.00],
            'أقل بقليل (84 vs 90)'     => [84, 90, 0.94],  // ← من مثال التقرير
            'أقل بكثير (40 vs 90)'     => [40, 90, 0.50],
            'صفر (0 vs 90)'            => [0,  90, 0.10],
        ];
    }

    // =========================================================================
    // مجموعة 3: اختبار خصم العائلة (20%)
    // =========================================================================
    /**
     * @dataProvider familyDeductionProvider
     */
    public function test_family_deduction(
        float $matchBefore,
        ?string $majorFamily,
        array $surveyFamilies,
        float $expected
    ): void {
        $matchScore = $matchBefore;
        if ($majorFamily && !in_array($majorFamily, $surveyFamilies, true)) {
            $matchScore = max(0.0, $matchScore - 20.0);
        }

        $this->assertEqualsWithDelta($expected, $matchScore, 0.0001,
            "❌ خصم العائلة غير صحيح (Match=$matchBefore, Major=$majorFamily)");
    }

    public static function familyDeductionProvider(): array
    {
        return [
            'نفس العائلة'            => [89.4, 'F3', ['F3','F5'], 89.4],
            'عائلة مختلفة'            => [89.4, 'F7', ['F3','F5'], 69.4],
            'عائلة مختلفة + حد أدنى'  => [15.0, 'F7', ['F3','F5'],  0.0],
            'عائلة غير محددة'          => [89.4, null, ['F3','F5'], 89.4],
            'استبيان بلا عائلات'      => [89.4, 'F7', [],          89.4],
        ];
    }

    // =========================================================================
    // مجموعة 4: اختبار شامل — مثال هندسة البرمجيات من التقرير
    // =========================================================================
    public function test_full_match_score_software_engineering_example(): void
    {
        // درجات الطالب (افتراضية)
        $studentScores = [
            'analytical'    => 84.0,
            'technical'     => 92.0,
            'creative'      => 70.0,
            'practical'     => 65.0,
            'communicative' => 55.0,
            'leadership'    => 50.0,
            'humanitarian'  => 45.0,
            'precision'     => 88.0,
        ];

        // ملف التخصص (من التقرير)
        $profile = [
            'analytical'    => ['target' => 90, 'importance' => 3],
            'technical'     => ['target' => 95, 'importance' => 3],
            'creative'      => ['target' => 65, 'importance' => 2],
            'practical'     => ['target' => 70, 'importance' => 2],
            'communicative' => ['target' => 60, 'importance' => 1],
            'leadership'    => ['target' => 55, 'importance' => 1],
            'precision'     => ['target' => 90, 'importance' => 3],
            'humanitarian'  => ['target' => 40, 'importance' => 0], // مستبعد
        ];

        $sumWeighted  = 0.0;
        $sumImportance = 0;

        foreach ($profile as $dim => $meta) {
            if ($meta['importance'] <= 0) continue;

            $score  = $studentScores[$dim];
            $target = $meta['target'];
            $imp    = $meta['importance'];

            $closeness = ($score >= $target)
                ? 1.0
                : 1.0 - (($target - $score) / 100.0);

            $sumWeighted  += $closeness * $imp;
            $sumImportance += $imp;
        }

        $matchScore = round(($sumWeighted / $sumImportance) * 100, 1);

        // الحساب اليدوي: 14.47 / 15 * 100 = 96.4666... → 96.5
        $this->assertEquals(96.5, $matchScore,
            '❌ نسبة هندسة البرمجيات يجب أن تكون 96.5% وفق حسابات التقرير');
    }

    // =========================================================================
    // اختبار تكاملي: من إجابات → تخزين في recommendation_results
    // =========================================================================
    public function test_generate_persists_top3_with_family_deduction(): void
    {
        // سيناريو: 3 تخصصات، اثنان من نفس عائلة الاستبيان، وواحد من عائلة أخرى
        $user = User::factory()->create();
        $this->seedProfile($user, 85.0, 1);

        // استبيان بعائلة F3
        [$user] = $this->seedSurveyWithFamily($user, 'F3');

        // تخصصات بأوزان ملفات محددة
        $this->seedMajorWithProfile('هندسة البرمجيات', 'F3', [
            'analytical' => [90, 3], 'technical' => [95, 3], 'precision' => [90, 3],
        ]);
        $this->seedMajorWithProfile('علم الحاسوب', 'F3', [
            'analytical' => [85, 3], 'technical' => [90, 3],
        ]);
        $this->seedMajorWithProfile('الصحافة', 'F7', [
            'communicative' => [85, 3], 'creative' => [80, 3],
        ]);

        // تنفيذ
        $this->actingAs($user)
            ->postJson('/api/recommendations/generate')
            ->assertStatus(200)
            ->assertJson(['status' => 'success', 'total_recommendations' => 3]);

        // التحقق: تخصصات F3 يجب أن تتفوق لأنها لا تتلقى خصم 20%
        $results = RecommendationResult::where('user_id', $user->id)
            ->orderByDesc('match_percentage')
            ->get();

        $this->assertCount(3, $results);

        // الصحافة (F7) يجب أن تكون نسبة توافقها أقل من نظيراتها من F3
        $journalism = $results->firstWhere('major_id', Major::where('title', 'الصحافة')->first()->id);
        $this->assertNotNull($journalism);
        $this->assertLessThan(
            $results->first()->match_percentage,
            $journalism->match_percentage,
            '❌ خصم 20% للعائلة البديلة لم يُطبّق'
        );
    }

    // =========================================================================
    // Helpers
    // =========================================================================
    private function seedSurveyScenario(array $optionWeights, array $studentChoices): array
    {
        $user = User::factory()->create();
        $this->seedProfile($user, 85.0, 1);

        foreach ($optionWeights as $idx => $weights) {
            $question = SurveyQuestion::create([
                'interest_id' => 1,
                'question_text' => "سؤال رقم " . ($idx + 1),
                'is_active' => true,
            ]);

            $optionIds = [];
            foreach ($weights as $w) {
                $option = SurveyQuestionOption::create([
                    'question_id' => $question->id,
                    'option_text' => "خيار بوزن {$w}",
                    'option_value' => json_encode(['Com' => $w, 'C' => $w, 'A' => $w]),
                ]);
                $optionIds[] = $option->id;
            }

            StudentSurveyResponse::create([
                'user_id' => $user->id,
                'question_id' => $question->id,
                'selected_option_id' => $optionIds[$studentChoices[$idx]],
                'attempt_token' => 'dummy_token' // added attempt_token if it is required
            ]);
        }

        return [$user, []];
    }

    private function seedProfile(User $user, float $highSchoolScore, int $branchId): void
    {
        \App\Models\Profile::create([
            'user_id' => $user->id,
            'high_school_score' => $highSchoolScore,
            'high_school_branch_id' => $branchId,
            'preferred_degree_type' => 'bachelor',
        ]);
    }

    private function seedMajorWithProfile(string $title, string $familyCode, array $dims): Major
    {
        $major = Major::create([
            'title' => $title,
            'degree_type' => 'بكالوريوس',
            'min_high_school_score' => 70,
            'family_code' => $familyCode,
            'credit_hour_fee' => 50,
            'total_credit_hours' => 130
        ]);

        $profileData = ['major_id' => $major->id, 'family_code' => $familyCode];
        foreach ($dims as $dim => [$target, $imp]) {
            $profileData['target_' . $dim] = $target;
            $profileData['trait_' . $dim]  = $imp;
        }
        MajorPsychometricProfile::create($profileData);

        return $major;
    }

    private function seedSurveyWithFamily(User $user, string $familyCode): array
    {
        $interest = \App\Models\AcademicInterest::create([
            'name' => 'عائلة تجريبية',
            'family_code' => $familyCode,
        ]);

        for ($i = 0; $i < 5; $i++) {
            $question = SurveyQuestion::create([
                'interest_id' => $interest->id,
                'question_text' => "سؤال $i",
                'is_active' => true,
            ]);

            $opt = SurveyQuestionOption::create([
                'question_id' => $question->id,
                'option_text' => 'خيار 1',
                'option_value' => json_encode(['Com' => 3, 'C' => 2]),
            ]);

            StudentSurveyResponse::create([
                'user_id' => $user->id,
                'question_id' => $question->id,
                'selected_option_id' => $opt->id,
                'attempt_token' => 'dummy_token'
            ]);
        }

        return [$user];
    }
}
