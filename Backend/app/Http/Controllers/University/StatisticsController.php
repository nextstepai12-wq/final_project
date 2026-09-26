<?php

namespace App\Http\Controllers\University;

use App\Http\Controllers\Controller;
use App\Models\Faculty;
use App\Models\Deanship;
use App\Models\Major;
use App\Models\StudentProfile;
use App\Models\RecommendationResult;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class StatisticsController extends Controller
{
    public function index(Request $request)
    {
        $universityId = Auth::user()->university_id;

        /*
        |--------------------------------------------------------------------------
        | 0) قراءة الفلاتر من الرابط
        |--------------------------------------------------------------------------
        */
        $range = (int) $request->query('range', 90);
        if (!in_array($range, [30, 90, 365])) {
            $range = 90;
        }

        // 'ALL' أو فاضي = بدون تحديد
        $collegeId   = $request->query('college_id')   ?: null;
        $deanshipId  = $request->query('deanship_id')  ?: null;
        $majorId     = $request->query('major_id')     ?: null;

        if ($collegeId === 'ALL')  $collegeId = null;
        if ($deanshipId === 'ALL') $deanshipId = null;
        if ($majorId === 'ALL')    $majorId = null;

        // تأكيد إنه القيم فعلاً تابعة لهاي الجامعة (حماية بسيطة)
        if ($majorId && !Major::whereHas('deanship.faculty', function ($q) use ($universityId) {
                $q->where('university_id', $universityId);
            })->where('id', $majorId)->exists()) {
            $majorId = null;
        }
        if ($deanshipId && !Deanship::whereHas('faculty', function ($q) use ($universityId) {
                $q->where('university_id', $universityId);
            })->where('id', $deanshipId)->exists()) {
            $deanshipId = null;
        }
        if ($collegeId && !Faculty::where('university_id', $universityId)->where('id', $collegeId)->exists()) {
            $collegeId = null;
        }

        /*
        |--------------------------------------------------------------------------
        | 1) بيانات هرم الكلية → العمادة → التخصص (تُستخدم بمودال الفلتر بالـ JS)
        |--------------------------------------------------------------------------
        */
        $allFaculties = Faculty::where('university_id', $universityId)
            ->get(['id', 'name']);

        $allDeanships = Deanship::whereHas('faculty', function ($q) use ($universityId) {
                $q->where('university_id', $universityId);
            })->get(['id', 'name', 'faculty_id']);

        $allMajors = Major::whereHas('deanship.faculty', function ($q) use ($universityId) {
                $q->where('university_id', $universityId);
            })->get(['id', 'title', 'deanship_id']);

        /*
        |--------------------------------------------------------------------------
        | 2) تحديد "الكلية الفعلية" ضمن النطاق المختار (لعنوان الرسم والفلترة)
        |--------------------------------------------------------------------------
        */
        $effectiveFacultyId = null;
        if ($majorId) {
            $effectiveFacultyId = Major::find($majorId)?->deanship?->faculty_id;
        } elseif ($deanshipId) {
            $effectiveFacultyId = Deanship::find($deanshipId)?->faculty_id;
        } elseif ($collegeId) {
            $effectiveFacultyId = (int) $collegeId;
        }

        // تسمية النطاق المختار (لعرضها بالعنوان الفرعي وبتقرير الـ PDF)
        $scopeLabel = null;
        if ($majorId) {
            $scopeLabel = Major::find($majorId)?->title;
        } elseif ($deanshipId) {
            $scopeLabel = Deanship::find($deanshipId)?->name;
        } elseif ($collegeId) {
            $facultyName = Faculty::find($collegeId)?->name;
            $scopeLabel = $facultyName ? 'كلية ' . $facultyName : null;
        }

        /*
        |--------------------------------------------------------------------------
        | 3) استعلام الطلاب الأساسي (مع تطبيق الفلتر الهرمي) — دالة تُعيد Query جديد بكل استدعاء
        |--------------------------------------------------------------------------
        */
        $baseStudentsQuery = function () use ($universityId, $majorId, $deanshipId, $collegeId) {
            $q = StudentProfile::where('current_university_id', $universityId);

            if ($majorId) {
                $q->where('current_major_id', $majorId);
            } elseif ($deanshipId) {
                $q->whereHas('currentMajor', function ($qq) use ($deanshipId) {
                    $qq->where('deanship_id', $deanshipId);
                });
            } elseif ($collegeId) {
                $q->whereHas('currentMajor.deanship', function ($qq) use ($collegeId) {
                    $qq->where('faculty_id', $collegeId);
                });
            }

            return $q;
        };

        /*
        |--------------------------------------------------------------------------
        | 4) إجمالي الطلاب المسجلين (ضمن النطاق)
        |--------------------------------------------------------------------------
        */
        $totalStudents = $baseStudentsQuery()->count();

        /*
        |--------------------------------------------------------------------------
        | 5) توزيع الطلاب حسب النوع (طالب جديد / طالب جامعي)
        |--------------------------------------------------------------------------
        */
        $studentTypeDistribution = $baseStudentsQuery()
            ->select('student_type', DB::raw('count(*) as total'))
            ->groupBy('student_type')
            ->pluck('total', 'student_type');

        $newStudentCount = $studentTypeDistribution['new_student'] ?? 0;
        $universityStudentCount = $studentTypeDistribution['university_student'] ?? 0;
        $newStudentPercent = $totalStudents > 0 ? round(($newStudentCount / $totalStudents) * 100) : 0;
        $universityStudentPercent = $totalStudents > 0 ? 100 - $newStudentPercent : 0;

        /*
        |--------------------------------------------------------------------------
        | 6) التخصصات ضمن النطاق المختار (لاستخدامها بالتوصيات)
        |--------------------------------------------------------------------------
        */
        $majorIdsQuery = Major::whereHas('deanship.faculty', function ($q) use ($universityId) {
            $q->where('university_id', $universityId);
        });

        if ($majorId) {
            $majorIdsQuery->where('id', $majorId);
        } elseif ($deanshipId) {
            $majorIdsQuery->where('deanship_id', $deanshipId);
        } elseif ($collegeId) {
            $majorIdsQuery->whereHas('deanship', function ($q) use ($collegeId) {
                $q->where('faculty_id', $collegeId);
            });
        }

        $majorIds = $majorIdsQuery->pluck('id');

        /*
        |--------------------------------------------------------------------------
        | 7) متوسط نسبة التوافق + نسبة الطلاب بتوافق مرتفع (>= 80%)
        |--------------------------------------------------------------------------
        */
        $recommendations = RecommendationResult::whereIn('major_id', $majorIds)->get();

        $avgMatchPercentage = $recommendations->count() > 0
            ? round($recommendations->avg('match_percentage'), 1)
            : 0;

        $highMatchPercent = $recommendations->count() > 0
            ? round(($recommendations->where('match_percentage', '>=', 80)->count() / $recommendations->count()) * 100)
            : 0;

        /*
        |--------------------------------------------------------------------------
        | 8) التخصص الأكثر إقبالاً (أعلى عدد توصيات) ضمن النطاق
        |--------------------------------------------------------------------------
        */
        $topMajorRow = RecommendationResult::whereIn('major_id', $majorIds)
            ->select('major_id', DB::raw('count(*) as total'))
            ->groupBy('major_id')
            ->orderByDesc('total')
            ->with('major')
            ->first();

        $topMajorName = $topMajorRow?->major?->title ?? '—';
        $topMajorStudentCount = $topMajorRow?->total ?? 0;

        /*
        |--------------------------------------------------------------------------
        | 9) عدد الطلاب حسب الكلية — لو في نطاق محدد بيظهر عمود الكلية هاي بس
        |--------------------------------------------------------------------------
        */
        $facultiesForChart = $effectiveFacultyId
            ? $allFaculties->where('id', $effectiveFacultyId)
            : $allFaculties;

        $studentsByFaculty = $facultiesForChart->map(function ($faculty) use ($deanshipId, $majorId) {
            $q = StudentProfile::whereHas('currentMajor.deanship', function ($qq) use ($faculty) {
                $qq->where('faculty_id', $faculty->id);
            });

            if ($majorId) {
                $q->where('current_major_id', $majorId);
            } elseif ($deanshipId) {
                $q->whereHas('currentMajor', function ($qq) use ($deanshipId) {
                    $qq->where('deanship_id', $deanshipId);
                });
            }

            return [
                'id' => $faculty->id,
                'name' => $faculty->name,
                'count' => $q->count(),
            ];
        })->values();

        /*
        |--------------------------------------------------------------------------
        | 10) أفضل / أقل 5 تخصصات إقبالاً (ضمن النطاق)
        |--------------------------------------------------------------------------
        */
        $programStats = RecommendationResult::whereIn('major_id', $majorIds)
            ->select('major_id', DB::raw('count(*) as students'), DB::raw('avg(match_percentage) as avg_match'))
            ->groupBy('major_id')
            ->with('major')
            ->get()
            ->map(function ($row) {
                return [
                    'name' => $row->major?->title ?? '—',
                    'students' => $row->students,
                    'acceptance' => round($row->avg_match),
                ];
            });

        $topPrograms = $programStats->sortByDesc('students')->take(5)->values();
        $bottomPrograms = $programStats->sortBy('students')->take(5)->values();

        /*
        |--------------------------------------------------------------------------
        | 11) نمو الطلاب عبر الوقت (بحسب الفلتر الزمني والهرمي معًا)
        |--------------------------------------------------------------------------
        */
        $growthRaw = $baseStudentsQuery()
            ->where('created_at', '>=', now()->subDays($range))
            ->select(DB::raw("TO_CHAR(created_at, 'YYYY-MM') as month"), DB::raw('count(*) as total'))
            ->groupBy('month')
            ->orderBy('month')
            ->pluck('total', 'month');

        /*
        |--------------------------------------------------------------------------
        | 12) توزيع الطلاب حسب نسبة التوافق (Buckets) — ضمن النطاق
        |--------------------------------------------------------------------------
        */
        $matchBuckets = [
            ['name' => 'أقل من 50%', 'min' => 0,  'max' => 49],
            ['name' => '50% - 59%',  'min' => 50, 'max' => 59],
            ['name' => '60% - 69%',  'min' => 60, 'max' => 69],
            ['name' => '70% - 79%',  'min' => 70, 'max' => 79],
            ['name' => '80% وأكثر',  'min' => 80, 'max' => 100],
        ];

        $matchPercentageDistribution = collect($matchBuckets)->map(function ($bucket) use ($recommendations) {
            return [
                'name'  => $bucket['name'],
                'count' => $recommendations->whereBetween('match_percentage', [$bucket['min'], $bucket['max']])->count(),
            ];
        })->values();

        return view('university.statistics', compact(
            'totalStudents',
            'newStudentCount',
            'universityStudentCount',
            'newStudentPercent',
            'universityStudentPercent',
            'avgMatchPercentage',
            'highMatchPercent',
            'topMajorName',
            'topMajorStudentCount',
            'studentsByFaculty',
            'topPrograms',
            'bottomPrograms',
            'growthRaw',
            'matchPercentageDistribution',
            'range',
            'allFaculties',
            'allDeanships',
            'allMajors',
            'collegeId',
            'deanshipId',
            'majorId',
            'scopeLabel'
        ));
    }
}
