<?php

namespace App\Services;

use App\Models\StudentSurveyResponse;
use App\Models\SurveyQuestion;
use App\Models\SurveyQuestionOption;

class PsychometricScoringService
{
    // أبعاد النموذج السيكومتري
    public const DIMENSIONS = [
        'analytical', 'technical', 'creative', 'practical',
        'communicative', 'leadership', 'humanitarian', 'precision'
    ];

    public const DIMENSION_MAP = [
        'A'   => 'analytical',
        'T'   => 'technical',
        'C'   => 'creative',
        'P'   => 'practical',
        'Com' => 'communicative',
        'L'   => 'leadership',
        'H'   => 'humanitarian',
        'Pr'  => 'precision',
    ];

    /**
     * حساب النسب المئوية السيكومترية للطالب بناءً على إجاباته
     * 
     * @param int $userId
     * @return array يحتوي على ['percentages' => [...], 'family_codes' => [...]]
     */
    public function calculateStudentPercentages(int $userId): array
    {
        $responses = StudentSurveyResponse::where('user_id', $userId)
            ->select('id', 'question_id', 'selected_option_id')
            ->with('selectedOption:id,option_value')
            ->get();

        $studentPoints = [];
        $questionIds = $responses->pluck('question_id')->unique()->values()->all();

        // 1. حساب النقاط الخام (Raw Scores) للطالب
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

        // 2. حساب الحد الأقصى للنقاط (Max Possible Score)
        $maxPoints = [];
        if (!empty($questionIds)) {
            $options = SurveyQuestionOption::whereIn('question_id', $questionIds)
                ->select('question_id', 'option_value')
                ->get()
                ->groupBy('question_id');

            foreach ($options as $qId => $qOptions) {
                $qDimWeights = [];
                foreach ($qOptions as $opt) {
                    $w = json_decode($opt->option_value, true);
                    if (is_array($w)) {
                        foreach ($w as $dimCode => $val) {
                            $dimName = self::DIMENSION_MAP[$dimCode] ?? strtolower($dimCode);
                            $qDimWeights[$dimName][] = (float) $val;
                        }
                    }
                }
                foreach (self::DIMENSIONS as $dimName) {
                    $weights = $qDimWeights[$dimName] ?? [0.0];
                    // الاستبيان يتيح اختيار خيار واحد فقط،
                    // لذا الحد الأقصى الممكن تحقيقه للسؤال في البعد هو أعلى وزن بين الخيارات
                    $maxWeight = !empty($weights) ? max($weights) : 0.0;
                    $maxPoints[$dimName] = ($maxPoints[$dimName] ?? 0.0) + $maxWeight;
                }
            }
        }

        // 3. التطبيع المعياري (Normalization)
        $percentages = [];
        foreach (self::DIMENSIONS as $dimName) {
            $earned = (float) ($studentPoints[$dimName] ?? 0.0);
            $max = (float) ($maxPoints[$dimName] ?? 0.0);
            $pct = $max > 0 ? ($earned / $max) * 100.0 : 0.0;
            $percentages[$dimName] = round(max(0.0, min(100.0, $pct)), 1);
        }

        // 4. استخراج العائلات الأكاديمية
        $familyCodes = SurveyQuestion::whereIn('survey_questions.id', $questionIds)
            ->join('academic_interests', 'survey_questions.interest_id', '=', 'academic_interests.id')
            ->pluck('academic_interests.family_code')
            ->filter()
            ->unique()
            ->values()
            ->all();

        return [
            'percentages'  => $percentages,
            'family_codes' => $familyCodes,
        ];
    }
}
