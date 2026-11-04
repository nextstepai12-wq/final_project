<?php

namespace App\Http\Controllers\API\University;

use App\Http\Controllers\Controller;
use App\Http\Controllers\University\Concerns\ResolvesInstitution;
use App\Models\Major;
use App\Models\RecommendationResult;
use App\Models\StudentProfile;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class StatisticsController extends Controller
{
    use ResolvesInstitution;

    public function index(Request $request): JsonResponse
    {
        [$university, $isUniversity, $isCollege] = $this->institution();

        // الفترة الزمنية: 30 أو 90 أو 365 يومًا.
        $range = (int) $request->query('range', 90);

        if (!in_array($range, [30, 90, 365], true)) {
            $range = 90;
        }

        // جلب الهيكل الأكاديمي الخاص بالمؤسسة الحالية.
        $allFaculties = $this->facultiesFor($university);
        $allDeanships = $this->deanshipsFor($university);

        $allMajors = Major::whereIn(
            'deanship_id',
            $allDeanships->pluck('id')
        )->get([
            'id',
            'title',
            'deanship_id',
        ]);

        // قراءة الفلاتر.
        $collegeId = $this->cleanId(
            $request->query('college_id')
        );

        $deanshipId = $this->cleanId(
            $request->query('deanship_id')
        );

        $majorId = $this->cleanId(
            $request->query('major_id')
        );

        // التأكد أن الفلاتر تتبع المؤسسة الحالية.
        if ($collegeId && !$allFaculties->contains('id', $collegeId)) {
            $collegeId = null;
        }

        if ($deanshipId && !$allDeanships->contains('id', $deanshipId)) {
            $deanshipId = null;
        }

        if ($majorId && !$allMajors->contains('id', $majorId)) {
            $majorId = null;
        }

        // تحديد التخصصات الداخلة في نطاق الإحصائيات.
        $scopedMajors = $allMajors
            ->when(
                $majorId,
                fn ($collection) => $collection->where('id', $majorId)
            )
            ->when(
                !$majorId && $deanshipId,
                fn ($collection) => $collection->where(
                    'deanship_id',
                    $deanshipId
                )
            )
            ->when(
                !$majorId && !$deanshipId && $collegeId,
                function ($collection) use ($allDeanships, $collegeId) {

                    $deanshipIds = $allDeanships
                        ->where('college_id', $collegeId)
                        ->pluck('id');

                    return $collection->whereIn(
                        'deanship_id',
                        $deanshipIds
                    );
                }
            );

        $scopedMajorIds = $scopedMajors->pluck('id')->values();

        $filtered = $majorId || $deanshipId || $collegeId;

        // اسم النطاق المختار.
        $scopeLabel = null;

        if ($majorId) {
            $scopeLabel = $allMajors->firstWhere('id', $majorId)?->title;
        } elseif ($deanshipId) {
            $scopeLabel = $allDeanships->firstWhere('id', $deanshipId)?->name;
        } elseif ($collegeId) {
            $facultyName = $allFaculties
                ->firstWhere('id', $collegeId)?->name;

            $scopeLabel = $facultyName
                ? 'كلية ' . $facultyName
                : null;
        }

        // الطلاب ضمن المؤسسة والنطاق المحدد.
        $students = fn () => StudentProfile::where(
            'current_university_id',
            $university->id
        )->when(
            $filtered,
            fn ($query) => $query->whereIn(
                'current_major_id',
                $scopedMajorIds
            )
        );

        $totalStudents = $students()->count();

        // توزيع الطلاب حسب النوع.
        $typeCounts = $students()
            ->select(
                'student_type',
                DB::raw('count(*) as total')
            )
            ->groupBy('student_type')
            ->pluck('total', 'student_type');

        $newStudentCount = (int) ($typeCounts['new_student'] ?? 0);

        $universityStudentCount = (int) (
            $typeCounts['university_student'] ?? 0
        );

        $newStudentPercent = $totalStudents > 0
            ? (int) round($newStudentCount / $totalStudents * 100)
            : 0;

        $universityStudentPercent = $totalStudents > 0
            ? 100 - $newStudentPercent
            : 0;

        // توصيات طلاب المؤسسة فقط وفي نطاق التخصصات المختارة.
        $studentUserIds = StudentProfile::where(
            'current_university_id',
            $university->id
        )
            ->when(
                $filtered,
                fn ($query) => $query->whereIn(
                    'current_major_id',
                    $scopedMajorIds
                )
            )
            ->select('user_id');

        $recs = fn () => RecommendationResult::whereIn(
            'user_id',
            $studentUserIds
        )->whereIn(
            'major_id',
            $scopedMajorIds
        );

        // ملخص التوصيات.
        $recSummary = $recs()
            ->selectRaw(
                'count(*) as total,
                 avg(match_percentage) as avg_match,
                 sum(case when match_percentage >= 80 then 1 else 0 end) as high'
            )
            ->first();

        $recTotal = (int) ($recSummary->total ?? 0);

        $avgMatchPercentage = $recTotal
            ? round((float) $recSummary->avg_match, 1)
            : 0;

        $highMatchPercent = $recTotal
            ? (int) round($recSummary->high / $recTotal * 100)
            : 0;

        // أداء كل تخصص.
        $programStats = $recs()
            ->select(
                'major_id',
                DB::raw('count(distinct user_id) as students'),
                DB::raw('avg(match_percentage) as avg_match')
            )
            ->groupBy('major_id')
            ->get();

        $titles = $scopedMajors->pluck('title', 'id');

        $programStats = $programStats->map(fn ($row) => [
            'name' => $titles[$row->major_id] ?? '—',
            'students' => (int) $row->students,
            'acceptance' => (int) round($row->avg_match),
        ]);

        $topPrograms = $programStats
            ->sortByDesc('students')
            ->take(5)
            ->values();

        $bottomPrograms = $programStats
            ->sortBy('students')
            ->take(5)
            ->values();

        $topMajorName = $topPrograms->first()['name'] ?? '—';

        $topMajorStudentCount = $topPrograms
            ->first()['students'] ?? 0;

        // تجميع الطلاب حسب الكليات أو العمادات.
        $countsByMajor = $students()
            ->select(
                'current_major_id',
                DB::raw('count(*) as total')
            )
            ->whereNotNull('current_major_id')
            ->groupBy('current_major_id')
            ->pluck('total', 'current_major_id');

        $majorToDeanship = $allMajors->pluck('deanship_id', 'id');

        if ($isUniversity) {

            $deanshipToCollege = $allDeanships->pluck(
                'college_id',
                'id'
            );

            $byGroup = [];

            foreach ($countsByMajor as $majorIdKey => $count) {

                $deanship = $majorToDeanship[$majorIdKey] ?? null;
                $college = $deanshipToCollege[$deanship] ?? null;

                if ($college) {
                    $byGroup[$college] = (
                        $byGroup[$college] ?? 0
                    ) + $count;
                }
            }

            $studentsByFaculty = $allFaculties
                ->when(
                    $collegeId,
                    fn ($collection) => $collection->where('id', $collegeId)
                )
                ->map(fn ($faculty) => [
                    'id' => $faculty->id,
                    'name' => $faculty->name,
                    'count' => (int) ($byGroup[$faculty->id] ?? 0),
                ])
                ->values();

        } else {

            $byGroup = [];

            foreach ($countsByMajor as $majorIdKey => $count) {

                $deanship = $majorToDeanship[$majorIdKey] ?? null;

                if ($deanship) {
                    $byGroup[$deanship] = (
                        $byGroup[$deanship] ?? 0
                    ) + $count;
                }
            }

            $studentsByFaculty = $allDeanships
                ->when(
                    $deanshipId,
                    fn ($collection) => $collection->where('id', $deanshipId)
                )
                ->map(fn ($deanship) => [
                    'id' => $deanship->id,
                    'name' => $deanship->name,
                    'count' => (int) ($byGroup[$deanship->id] ?? 0),
                ])
                ->values();
        }

        // نمو الطلاب عبر الأشهر.
        $growthRaw = $students()
            ->where('created_at', '>=', now()->subDays($range))
            ->select(
                DB::raw("TO_CHAR(created_at, 'YYYY-MM') as month"),
                DB::raw('count(*) as total')
            )
            ->groupBy('month')
            ->orderBy('month')
            ->pluck('total', 'month');

        // توزيع نسب التوافق.
        $bucketRow = $recs()->selectRaw("
            sum(case when match_percentage < 50 then 1 else 0 end) as b1,
            sum(case when match_percentage >= 50 and match_percentage < 60 then 1 else 0 end) as b2,
            sum(case when match_percentage >= 60 and match_percentage < 70 then 1 else 0 end) as b3,
            sum(case when match_percentage >= 70 and match_percentage < 80 then 1 else 0 end) as b4,
            sum(case when match_percentage >= 80 then 1 else 0 end) as b5
        ")->first();

        $matchPercentageDistribution = collect([
            [
                'name' => 'أقل من 50%',
                'count' => (int) ($bucketRow->b1 ?? 0),
            ],
            [
                'name' => '50% - 59%',
                'count' => (int) ($bucketRow->b2 ?? 0),
            ],
            [
                'name' => '60% - 69%',
                'count' => (int) ($bucketRow->b3 ?? 0),
            ],
            [
                'name' => '70% - 79%',
                'count' => (int) ($bucketRow->b4 ?? 0),
            ],
            [
                'name' => '80% وأكثر',
                'count' => (int) ($bucketRow->b5 ?? 0),
            ],
        ]);

        return response()->json([
            'success' => true,

            'data' => [
                'totalStudents' => $totalStudents,
                'newStudentCount' => $newStudentCount,
                'universityStudentCount' => $universityStudentCount,
                'newStudentPercent' => $newStudentPercent,
                'universityStudentPercent' => $universityStudentPercent,

                'avgMatchPercentage' => $avgMatchPercentage,
                'highMatchPercent' => $highMatchPercent,

                'topMajorName' => $topMajorName,
                'topMajorStudentCount' => $topMajorStudentCount,

                'studentsByFaculty' => $studentsByFaculty,
                'topPrograms' => $topPrograms,
                'bottomPrograms' => $bottomPrograms,

                'growthRaw' => $growthRaw,
                'matchPercentageDistribution' => $matchPercentageDistribution,

                'range' => $range,

                'allFaculties' => $allFaculties->map(fn ($faculty) => [
                    'id' => $faculty->id,
                    'name' => $faculty->name,
                ])->values(),

                'allDeanships' => $allDeanships->map(fn ($deanship) => [
                    'id' => $deanship->id,
                    'name' => $deanship->name,
                    'college_id' => $deanship->college_id,
                ])->values(),

                'allMajors' => $allMajors->map(fn ($major) => [
                    'id' => $major->id,
                    'title' => $major->title,
                    'deanship_id' => $major->deanship_id,
                ])->values(),

                'collegeId' => $collegeId,
                'deanshipId' => $deanshipId,
                'majorId' => $majorId,
                'scopeLabel' => $scopeLabel,

                'isUniversity' => $isUniversity,
                'isCollege' => $isCollege,
            ],
        ]);
    }

    private function cleanId($value): ?int
    {
        return ($value && $value !== 'ALL' && is_numeric($value))
            ? (int) $value
            : null;
    }
}
