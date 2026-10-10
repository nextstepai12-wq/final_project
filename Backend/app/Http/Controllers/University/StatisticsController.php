<?php

namespace App\Http\Controllers\University;

use App\Http\Controllers\Controller;
use App\Http\Controllers\University\Concerns\ResolvesInstitution;
use App\Models\Deanship;
use App\Models\Major;
use App\Models\RecommendationResult;
use App\Models\StudentProfile;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class StatisticsController extends Controller
{
    use ResolvesInstitution;

    public function index(Request $request)
    {
        [$university, $isUniversity, $isCollege] = $this->institution();

        $range = (int) $request->query('range', 90);
        if (!in_array($range, [30, 90, 365], true)) {
            $range = 90;
        }

        // الهرم الكامل للمؤسسة (يُستخدم بمودال الفلتر)
        $allFaculties = $this->facultiesFor($university);
        $allDeanships = $this->deanshipsFor($university);
        $allMajors = Major::whereIn('deanship_id', $allDeanships->pluck('id'))
            ->get(['id', 'title', 'deanship_id']);

        // قراءة الفلاتر والتحقق إنها تابعة لهاي المؤسسة
        $collegeId  = $this->cleanId($request->query('college_id'));
        $deanshipId = $this->cleanId($request->query('deanship_id'));
        $majorId    = $this->cleanId($request->query('major_id'));

        if ($collegeId && !$allFaculties->contains('id', $collegeId)) {
            $collegeId = null;
        }
        if ($deanshipId && !$allDeanships->contains('id', $deanshipId)) {
            $deanshipId = null;
        }
        if ($majorId && !$allMajors->contains('id', $majorId)) {
            $majorId = null;
        }

        // التخصصات ضمن النطاق المختار (مصدر واحد للفلترة)
        $scopedMajors = $allMajors
            ->when($majorId, fn ($c) => $c->where('id', $majorId))
            ->when(!$majorId && $deanshipId, fn ($c) => $c->where('deanship_id', $deanshipId))
            ->when(!$majorId && !$deanshipId && $collegeId, function ($c) use ($allDeanships, $collegeId) {
                $ids = $allDeanships->where('college_id', $collegeId)->pluck('id');
                return $c->whereIn('deanship_id', $ids);
            });

        $scopedMajorIds = $scopedMajors->pluck('id')->values();
        $filtered = $majorId || $deanshipId || $collegeId;

        $scopeLabel = match (true) {
            (bool) $majorId    => $allMajors->firstWhere('id', $majorId)['title'] ?? $allMajors->firstWhere('id', $majorId)?->title,
            (bool) $deanshipId => $allDeanships->firstWhere('id', $deanshipId)['name'] ?? null,
            (bool) $collegeId  => ($n = $allFaculties->firstWhere('id', $collegeId)['name'] ?? null) ? 'كلية ' . $n : null,
            default            => null,
        };

        // طلاب النطاق: لو في فلتر، حسب التخصص الحالي. لو لا، كل طلاب المؤسسة
        $students = fn () => StudentProfile::where('current_university_id', $university->id)
            ->when($filtered, fn ($q) => $q->whereIn('current_major_id', $scopedMajorIds));

        $totalStudents = $students()->count();

        $typeCounts = $students()
            ->select('student_type', DB::raw('count(*) as total'))
            ->groupBy('student_type')
            ->pluck('total', 'student_type');

        $newStudentCount = (int) ($typeCounts['new_student'] ?? 0);
        $universityStudentCount = (int) ($typeCounts['university_student'] ?? 0);
        $newStudentPercent = $totalStudents > 0 ? (int) round($newStudentCount / $totalStudents * 100) : 0;
        $universityStudentPercent = $totalStudents > 0 ? 100 - $newStudentPercent : 0;

        // التوصيات لطلاب المؤسسة فقط، ضمن نطاق التخصصات المختار
        $studentUserIds = StudentProfile::where('current_university_id', $university->id)
            ->when($filtered, fn ($q) => $q->whereIn('current_major_id', $scopedMajorIds))
            ->select('user_id');
        $recs = fn () => RecommendationResult::whereIn('user_id', $studentUserIds)
            ->whereIn('major_id', $scopedMajorIds);

        $recSummary = $recs()
            ->selectRaw('count(*) as total, avg(match_percentage) as avg_match,
                         sum(case when match_percentage >= 80 then 1 else 0 end) as high')
            ->first();

        $recTotal = (int) ($recSummary->total ?? 0);
        $avgMatchPercentage = $recTotal ? round((float) $recSummary->avg_match, 1) : 0;
        $highMatchPercent = $recTotal ? (int) round($recSummary->high / $recTotal * 100) : 0;

        // أداء كل تخصص
        $programStats = $recs()
            ->select('major_id', DB::raw('count(distinct user_id) as students'), DB::raw('avg(match_percentage) as avg_match'))
            ->groupBy('major_id')
            ->get();

        $titles = $scopedMajors->pluck('title', 'id');

        $programStats = $programStats->map(fn ($r) => [
            'name'       => $titles[$r->major_id] ?? '—',
            'students'   => (int) $r->students,
            'acceptance' => (int) round($r->avg_match),
        ]);

        $topPrograms = $programStats->sortByDesc('students')->take(5)->values();
        $bottomPrograms = $programStats->sortBy('students')->take(5)->values();

        $topMajorName = $topPrograms->first()['name'] ?? '—';
        $topMajorStudentCount = $topPrograms->first()['students'] ?? 0;

        // الطلاب حسب الكلية (أو حسب العمادة لو المؤسسة بدون كليات): استعلام واحد
        $countsByMajor = $students()
            ->select('current_major_id', DB::raw('count(*) as total'))
            ->whereNotNull('current_major_id')
            ->groupBy('current_major_id')
            ->pluck('total', 'current_major_id');

        $majorToDeanship = $allMajors->pluck('deanship_id', 'id');

        if ($isUniversity) {
            $deanshipToCollege = $allDeanships->pluck('college_id', 'id');
            $byGroup = [];
            foreach ($countsByMajor as $mId => $cnt) {
                $cId = $deanshipToCollege[$majorToDeanship[$mId] ?? null] ?? null;
                if ($cId) {
                    $byGroup[$cId] = ($byGroup[$cId] ?? 0) + $cnt;
                }
            }
            $studentsByFaculty = $allFaculties
                ->when($collegeId, fn ($c) => $c->where('id', $collegeId))
                ->map(fn ($f) => ['id' => $f['id'], 'name' => $f['name'], 'count' => (int) ($byGroup[$f['id']] ?? 0)])
                ->values();
        } else {
            $byGroup = [];
            foreach ($countsByMajor as $mId => $cnt) {
                $dId = $majorToDeanship[$mId] ?? null;
                if ($dId) {
                    $byGroup[$dId] = ($byGroup[$dId] ?? 0) + $cnt;
                }
            }
            $studentsByFaculty = $allDeanships
                ->when($deanshipId, fn ($c) => $c->where('id', $deanshipId))
                ->map(fn ($d) => ['id' => $d['id'], 'name' => $d['name'], 'count' => (int) ($byGroup[$d['id']] ?? 0)])
                ->values();
        }

        // النمو عبر الزمن
        $growthRaw = $students()
            ->where('created_at', '>=', now()->subDays($range))
            ->select(DB::raw("TO_CHAR(created_at, 'YYYY-MM') as month"), DB::raw('count(*) as total'))
            ->groupBy('month')
            ->orderBy('month')
            ->pluck('total', 'month');

        // توزيع نسب التوافق: استعلام واحد
        $bucketRow = $recs()->selectRaw("
            sum(case when match_percentage < 50 then 1 else 0 end) as b1,
            sum(case when match_percentage >= 50 and match_percentage < 60 then 1 else 0 end) as b2,
            sum(case when match_percentage >= 60 and match_percentage < 70 then 1 else 0 end) as b3,
            sum(case when match_percentage >= 70 and match_percentage < 80 then 1 else 0 end) as b4,
            sum(case when match_percentage >= 80 then 1 else 0 end) as b5
        ")->first();

        $matchPercentageDistribution = collect([
            ['name' => 'أقل من 50%', 'count' => (int) ($bucketRow->b1 ?? 0)],
            ['name' => '50% - 59%',  'count' => (int) ($bucketRow->b2 ?? 0)],
            ['name' => '60% - 69%',  'count' => (int) ($bucketRow->b3 ?? 0)],
            ['name' => '70% - 79%',  'count' => (int) ($bucketRow->b4 ?? 0)],
            ['name' => '80% وأكثر',  'count' => (int) ($bucketRow->b5 ?? 0)],
        ]);

        return view('university.statistics', compact(
            'totalStudents', 'newStudentCount', 'universityStudentCount',
            'newStudentPercent', 'universityStudentPercent',
            'avgMatchPercentage', 'highMatchPercent',
            'topMajorName', 'topMajorStudentCount',
            'studentsByFaculty', 'topPrograms', 'bottomPrograms',
            'growthRaw', 'matchPercentageDistribution', 'range',
            'allFaculties', 'allDeanships', 'allMajors',
            'collegeId', 'deanshipId', 'majorId', 'scopeLabel',
            'isUniversity', 'isCollege'
        ));
    }

    private function cleanId($value): ?int
    {
        return ($value && $value !== 'ALL' && is_numeric($value)) ? (int) $value : null;
    }
}
