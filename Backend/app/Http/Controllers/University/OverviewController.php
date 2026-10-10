<?php

namespace App\Http\Controllers\University;

use App\Http\Controllers\Controller;
use App\Http\Controllers\University\Concerns\ResolvesInstitution;
use App\Models\Deanship;
use App\Models\Major;
use App\Models\RecommendationResult;
use App\Models\StudentProfile;
use Illuminate\Support\Facades\DB;

class OverviewController extends Controller
{
    use ResolvesInstitution;

    public function __invoke()
    {
        [$university, $isUniversity, $isCollege] = $this->institution();

        $now          = now();
        $currentFrom  = $now->copy()->subDays(30);
        $previousFrom = $now->copy()->subDays(60);

        $deanshipIds = Deanship::where('university_id', $university->id)->pluck('id');
        $activeDeanshipIds = Deanship::where('university_id', $university->id)
            ->where('status', 'active')->pluck('id');
        $majorIds = Major::whereIn('deanship_id', $deanshipIds)->pluck('id');
        $studentUserIds = StudentProfile::where('current_university_id', $university->id)
            ->select('user_id');
        $recs = fn () => RecommendationResult::whereIn('user_id', $studentUserIds)
            ->whereIn('major_id', $majorIds);

        // مؤشر عام: [الإجمالي، الاتجاه]
        $metric = function ($query, string $agg = 'count', ?string $column = null) use ($currentFrom, $previousFrom) {
            $run = fn ($q) => $agg === 'avg' ? $q->avg($column) : $q->count();

            $total    = $run(clone $query);
            $current  = $run((clone $query)->where('created_at', '>=', $currentFrom));
            $previous = $run((clone $query)->whereBetween('created_at', [$previousFrom, $currentFrom]));

            return ['value' => $total, 'trend' => $this->calcTrend($current, $previous)];
        };

        $candidates = [
            'value' => $recs()->distinct('user_id')->count('user_id'),
            'trend' => $this->calcTrend(
                $recs()->where('created_at', '>=', $currentFrom)->distinct('user_id')->count('user_id'),
                $recs()->whereBetween('created_at', [$previousFrom, $currentFrom])->distinct('user_id')->count('user_id')
            ),
        ];
        $avgMatch   = $metric($recs(), 'avg', 'match_percentage');
        $avgMatch['value'] = round($avgMatch['value'] ?? 0, 1);
        $programs   = $metric(Major::whereIn('deanship_id', $activeDeanshipIds));
        $enrolled   = $metric(
            StudentProfile::where('current_university_id', $university->id)
                ->where('student_type', 'university_student')
        );

        $topMajors = $recs()
            ->select('major_id', DB::raw('count(distinct user_id) as total'))
            ->groupBy('major_id')
            ->orderByDesc('total')
            ->limit(3)
            ->with('major:id,title')
            ->get()
            ->map(function ($row, $i) use ($currentFrom, $previousFrom, $recs) {
                $base = $recs()->where('major_id', $row->major_id);
                $current  = (clone $base)->where('created_at', '>=', $currentFrom)->distinct('user_id')->count('user_id');
                $previous = (clone $base)->whereBetween('created_at', [$previousFrom, $currentFrom])->distinct('user_id')->count('user_id');

                return [
                    'rank'  => $i + 1,
                    'name'  => $row->major->title ?? '-',
                    'total' => $row->total,
                    'trend' => $this->calcTrend($current, $previous),
                ];
            });

        return view('university.overview', [
            'stats' => [
                'candidates'       => $candidates,
                'avgMatch'         => $avgMatch,
                'activePrograms'   => $programs,
                'enrolledStudents' => $enrolled,
            ],
            'topMajors'    => $topMajors,
            'isUniversity' => $isUniversity,
            'isCollege'    => $isCollege,
        ]);
    }

    private function calcTrend($current, $previous): string
    {
        $current  = (float) $current;
        $previous = (float) $previous;

        if ($previous == 0) {
            return $current > 0 ? '+100%' : '0%';
        }

        $rounded = round((($current - $previous) / $previous) * 100);

        return $rounded == 0 ? '0%' : ($rounded > 0 ? '+' : '') . $rounded . '%';
    }
}
