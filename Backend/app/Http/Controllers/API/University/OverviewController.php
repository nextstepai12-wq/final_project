<?php

namespace App\Http\Controllers\API\University;

use App\Http\Controllers\Controller;
use App\Http\Controllers\University\Concerns\ResolvesInstitution;
use App\Models\Deanship;
use App\Models\Major;
use App\Models\RecommendationResult;
use App\Models\StudentProfile;
use Illuminate\Http\JsonResponse;
use Illuminate\Support\Facades\DB;

class OverviewController extends Controller
{
    use ResolvesInstitution;

    public function index(): JsonResponse
    {
        [$university, $isUniversity, $isCollege] = $this->institution();

        $now = now();
        $currentFrom = $now->copy()->subDays(30);
        $previousFrom = $now->copy()->subDays(60);

        // العمادات التابعة للجامعة.
        $deanshipIds = Deanship::where('university_id', $university->id)
            ->pluck('id');

        // العمادات النشطة.
        $activeDeanshipIds = Deanship::where('university_id', $university->id)
            ->where('status', 'active')
            ->pluck('id');

        // تخصصات الجامعة.
        $majorIds = Major::whereIn('deanship_id', $deanshipIds)
            ->pluck('id');

        // الطلاب التابعون للجامعة الحالية فقط.
        $studentUserIds = StudentProfile::where(
            'current_university_id',
            $university->id
        )->select('user_id');

        // استعلام التوصيات الخاصة بطلاب الجامعة وتخصصاتها.
        $recs = fn () => RecommendationResult::whereIn('user_id', $studentUserIds)
            ->whereIn('major_id', $majorIds);

        // حساب الإجمالي والاتجاه مقارنة بالفترة السابقة.
        $metric = function (
            $query,
            string $agg = 'count',
            ?string $column = null
        ) use ($currentFrom, $previousFrom) {

            $run = fn ($q) => $agg === 'avg'
                ? $q->avg($column)
                : $q->count();

            $total = $run(clone $query);

            $current = $run(
                (clone $query)->where('created_at', '>=', $currentFrom)
            );

            $previous = $run(
                (clone $query)->whereBetween(
                    'created_at',
                    [$previousFrom, $currentFrom]
                )
            );

            return [
                'value' => $total,
                'trend' => $this->calcTrend($current, $previous),
            ];
        };

        // عدد الطلاب الذين حصلوا على توصيات.
        $candidates = [
            'value' => $recs()
                ->distinct('user_id')
                ->count('user_id'),

            'trend' => $this->calcTrend(
                $recs()
                    ->where('created_at', '>=', $currentFrom)
                    ->distinct('user_id')
                    ->count('user_id'),

                $recs()
                    ->whereBetween(
                        'created_at',
                        [$previousFrom, $currentFrom]
                    )
                    ->distinct('user_id')
                    ->count('user_id')
            ),
        ];

        // متوسط نسبة التوافق.
        $avgMatch = $metric(
            $recs(),
            'avg',
            'match_percentage'
        );

        $avgMatch['value'] = round(
            (float) ($avgMatch['value'] ?? 0),
            1
        );

        // عدد البرامج النشطة.
        $programs = $metric(
            Major::whereIn('deanship_id', $activeDeanshipIds)
        );

        // عدد الطلاب الجامعيين المسجلين.
        $enrolled = $metric(
            StudentProfile::where(
                'current_university_id',
                $university->id
            )->where('student_type', 'university_student')
        );

        // أكثر ثلاثة تخصصات ظهورًا في التوصيات.
        $topMajors = $recs()
            ->select(
                'major_id',
                DB::raw('count(distinct user_id) as total')
            )
            ->groupBy('major_id')
            ->orderByDesc('total')
            ->limit(3)
            ->with('major:id,title')
            ->get()
            ->map(function ($row, $i) use (
                $currentFrom,
                $previousFrom,
                $recs
            ) {

                $base = $recs()->where(
                    'major_id',
                    $row->major_id
                );

                $current = (clone $base)
                    ->where('created_at', '>=', $currentFrom)
                    ->distinct('user_id')
                    ->count('user_id');

                $previous = (clone $base)
                    ->whereBetween(
                        'created_at',
                        [$previousFrom, $currentFrom]
                    )
                    ->distinct('user_id')
                    ->count('user_id');

                return [
                    'rank' => $i + 1,
                    'name' => $row->major->title ?? '-',
                    'total' => (int) $row->total,
                    'trend' => $this->calcTrend($current, $previous),
                ];
            })
            ->values();

        return response()->json([
            'success' => true,
            'data' => [
                'stats' => [
                    'candidates' => $candidates,
                    'avgMatch' => $avgMatch,
                    'activePrograms' => $programs,
                    'enrolledStudents' => $enrolled,
                ],
                'topMajors' => $topMajors,
                'isUniversity' => $isUniversity,
                'isCollege' => $isCollege,
            ],
        ]);
    }

    private function calcTrend($current, $previous): string
    {
        $current = (float) $current;
        $previous = (float) $previous;

        if ($previous == 0) {
            return $current > 0 ? '+100%' : '0%';
        }

        $rounded = round(
            (($current - $previous) / $previous) * 100
        );

        return $rounded == 0
            ? '0%'
            : ($rounded > 0 ? '+' : '') . $rounded . '%';
    }
}
