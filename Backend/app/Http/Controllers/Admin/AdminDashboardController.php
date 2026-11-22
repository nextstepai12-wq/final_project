<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Carbon\CarbonImmutable;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class AdminDashboardController extends Controller
{
    public function index(Request $request)
    {
        $now = CarbonImmutable::now();

        $period = (string) $request->query('period', '90days');

        $periods = [
            'today' => ['label' => 'اليوم', 'days' => 1],
            '7days' => ['label' => 'آخر 7 أيام', 'days' => 7],
            '30days' => ['label' => 'آخر 30 يومًا', 'days' => 30],
            '90days' => ['label' => 'آخر 90 يومًا', 'days' => 90],
            'academic_year' => ['label' => 'آخر 365 يومًا', 'days' => 365],
        ];

        $customStart = null;
        $customEnd = null;

        if ($period === 'custom') {
            try {
                $customStart = CarbonImmutable::createFromFormat(
                    '!Y-m-d',
                    (string) $request->query('from')
                );

                $customEnd = CarbonImmutable::createFromFormat(
                    '!Y-m-d',
                    (string) $request->query('to')
                );
            } catch (\Throwable) {
                $customStart = $customEnd = null;
            }

            if (
                ! $customStart
                || ! $customEnd
                || $customStart->greaterThan($customEnd)
                || $customStart->diffInDays($customEnd) > 365
                || $customEnd->greaterThan($now)
            ) {
                $customStart = $customEnd = null;
                $period = '90days';
            }
        } elseif (! array_key_exists($period, $periods)) {
            $period = '90days';
        }

        if ($period === 'custom' && $customStart && $customEnd) {
            $periodEnd = $customEnd->endOfDay();
            $periodStart = $customStart->startOfDay();

            $periodLabel =
                $periodStart->format('d/m/Y')
                . ' - '
                . $customEnd->format('d/m/Y');
        } else {
            $periodEnd = $now;
            $periodStart = $now
                ->startOfDay()
                ->subDays($periods[$period]['days'] - 1);

            $periodLabel = $periods[$period]['label'];
        }

        $periodDays =
            (int) $periodStart
                ->startOfDay()
                ->diffInDays($periodEnd->startOfDay()) + 1;

        $previousStart = $periodStart
            ->startOfDay()
            ->subDays($periodDays);

        $previousEnd = $periodStart->subSecond();

        /*
        |--------------------------------------------------------------------------
        | Cohort
        |--------------------------------------------------------------------------
        */

        $cohort = (string) $request->query('cohort', 'all');

        if (! in_array(
            $cohort,
            ['all', 'new_student', 'university_student'],
            true
        )) {
            $cohort = 'all';
        }

        /*
        |--------------------------------------------------------------------------
        | Overview aggregate query
        |--------------------------------------------------------------------------
        */

        $funnelUserCohortSql = '';
        $funnelProfileCohortSql = '';
        $funnelResponseCohortSql = '';

        if ($cohort !== 'all') {
            $funnelUserCohortSql =
                ' AND EXISTS (
                    SELECT 1
                    FROM student_profiles cohort_profile
                    WHERE cohort_profile.user_id = funnel_user.id
                      AND cohort_profile.student_type = ?
                )';

            $funnelProfileCohortSql =
                ' AND EXISTS (
                    SELECT 1
                    FROM student_profiles cohort_profile
                    WHERE cohort_profile.user_id = funnel_profile_user.id
                      AND cohort_profile.student_type = ?
                )';

            $funnelResponseCohortSql =
                ' AND EXISTS (
                    SELECT 1
                    FROM student_profiles cohort_profile
                    WHERE cohort_profile.user_id = response_user.id
                      AND cohort_profile.student_type = ?
                )';
        }

        /*
        |--------------------------------------------------------------------------
        | IMPORTANT:
        | Bindings must follow the exact order of ? placeholders in SQL.
        |--------------------------------------------------------------------------
        */

        $overviewBindings = [
            // total_students
            'student',

            // funnel_total
            'student',
            $periodStart,
            $periodEnd,
        ];

        if ($cohort !== 'all') {
            $overviewBindings[] = $cohort;
        }

        // funnel_profiles
        $overviewBindings[] = 'student';
        $overviewBindings[] = $periodStart;
        $overviewBindings[] = $periodEnd;

        if ($cohort !== 'all') {
            $overviewBindings[] = $cohort;
        }

        // period_responses
        $overviewBindings[] = 'student';
        $overviewBindings[] = $periodStart;
        $overviewBindings[] = $periodEnd;

        // funnel_responded
        $overviewBindings[] = 'student';
        $overviewBindings[] = $periodStart;
        $overviewBindings[] = $periodEnd;
        $overviewBindings[] = $periodStart;
        $overviewBindings[] = $periodEnd;

        if ($cohort !== 'all') {
            $overviewBindings[] = $cohort;
        }

        $overviewMetrics = DB::selectOne(
            'SELECT
                (SELECT COUNT(*)
                 FROM users
                 WHERE role = ?) AS total_students,

                (SELECT COUNT(*)
                 FROM users) AS total_users,

                (SELECT COUNT(*)
                 FROM universities) AS universities,

                (SELECT COUNT(*)
                 FROM majors) AS majors,

                (SELECT COUNT(*)
                 FROM training_courses) AS training_courses,

                (SELECT COUNT(*)
                 FROM users AS funnel_user
                 WHERE funnel_user.role = ?
                   AND funnel_user.created_at BETWEEN ? AND ?'
                . $funnelUserCohortSql
                . ') AS funnel_total,

                (SELECT COUNT(*)
                 FROM student_profiles AS funnel_profile
                 JOIN users AS funnel_profile_user
                   ON funnel_profile_user.id = funnel_profile.user_id
                 WHERE funnel_profile_user.role = ?
                   AND funnel_profile_user.created_at BETWEEN ? AND ?'
                . $funnelProfileCohortSql
                . ') AS funnel_profiles,

                (SELECT COUNT(*)
                 FROM student_survey_responses AS response
                 JOIN users AS response_user
                   ON response_user.id = response.user_id
                 WHERE response_user.role = ?
                   AND response.created_at BETWEEN ? AND ?) AS period_responses,

                (SELECT COUNT(DISTINCT response.user_id)
                 FROM student_survey_responses AS response
                 JOIN users AS response_user
                   ON response_user.id = response.user_id
                 WHERE response_user.role = ?
                   AND response_user.created_at BETWEEN ? AND ?
                   AND response.created_at BETWEEN ? AND ?'
                . $funnelResponseCohortSql
                . ') AS funnel_responded',
            $overviewBindings
        );

        $totalStudents = (int) $overviewMetrics->total_students;
        $totalUsers = (int) $overviewMetrics->total_users;
        $universityCount = (int) $overviewMetrics->universities;
        $majorCount = (int) $overviewMetrics->majors;
        $trainingCourseCount = (int) $overviewMetrics->training_courses;

        $funnelTotal = (int) $overviewMetrics->funnel_total;
        $funnelProfiles = (int) $overviewMetrics->funnel_profiles;
        $periodResponses = (int) $overviewMetrics->period_responses;
        $funnelResponded = (int) $overviewMetrics->funnel_responded;

        /*
        |--------------------------------------------------------------------------
        | Trend helper
        |--------------------------------------------------------------------------
        */

        $trend = fn (int $current, int $previous) => $previous > 0
            ? round((($current - $previous) / $previous) * 100, 1)
            : null;

        /*
        |--------------------------------------------------------------------------
        | Recommendation results
        |--------------------------------------------------------------------------
        */

        $resultCohortSql = $cohort === 'all'
            ? ''
            : ' AND EXISTS (
                SELECT 1
                FROM student_profiles cohort_profile
                WHERE cohort_profile.user_id = student.id
                  AND cohort_profile.student_type = ?
            )';

        $resultBindings = [
            // current_result_rows
            $periodStart,
            $periodEnd,

            // current_completed
            $periodStart,
            $periodEnd,

            // previous_completed
            $previousStart,
            $previousEnd,

            // period_recommendation_rows
            $periodStart,
            $periodEnd,

            // average_match
            $periodStart,
            $periodEnd,

            // funnel_completed result.created_at
            $periodStart,
            $periodEnd,

            // funnel_completed student.created_at
            $periodStart,
            $periodEnd,
        ];

        if ($cohort !== 'all') {
            $resultBindings[] = $cohort;
        }

        // WHERE student.role = ?
        $resultBindings[] = 'student';

        // WHERE result.created_at BETWEEN ? AND ?
        $resultBindings[] = $previousStart;
        $resultBindings[] = $periodEnd;

        $recommendationRows = DB::select(
            'SELECT
                GROUPING(DATE(result.created_at)) AS is_date_total,
                GROUPING(result.major_id) AS is_major_total,
                DATE(result.created_at) AS activity_date,
                result.major_id,
                MAX(major.title) AS major_title,

                COUNT(*) FILTER (
                    WHERE result.created_at BETWEEN ? AND ?
                ) AS current_result_rows,

                COUNT(DISTINCT result.user_id) FILTER (
                    WHERE result.created_at BETWEEN ? AND ?
                ) AS current_completed,

                COUNT(DISTINCT result.user_id) FILTER (
                    WHERE result.created_at BETWEEN ? AND ?
                ) AS previous_completed,

                COUNT(*) FILTER (
                    WHERE result.created_at BETWEEN ? AND ?
                ) AS period_recommendation_rows,

                AVG(result.match_percentage) FILTER (
                    WHERE result.created_at BETWEEN ? AND ?
                ) AS average_match,

                COUNT(DISTINCT result.user_id) FILTER (
                    WHERE result.created_at BETWEEN ? AND ?
                      AND student.created_at BETWEEN ? AND ?'
                    . $resultCohortSql
                    . '
                ) AS funnel_completed,

                COUNT(DISTINCT result.user_id) AS daily_completed

             FROM recommendation_results AS result

             JOIN users AS student
               ON student.id = result.user_id

             JOIN majors AS major
               ON major.id = result.major_id

             WHERE student.role = ?
               AND result.created_at BETWEEN ? AND ?

             GROUP BY GROUPING SETS (
                (DATE(result.created_at)),
                (result.major_id),
                ()
             )',
            $resultBindings
        );

        $recommendationTotal = collect($recommendationRows)
            ->first(
                fn ($row) =>
                    (int) $row->is_date_total === 1
                    && (int) $row->is_major_total === 1
            );

        $dailyAssessments = [];

        foreach ($recommendationRows as $row) {
            if (
                (int) $row->is_date_total === 0
                && $row->activity_date !== null
            ) {
                $dailyAssessments[(string) $row->activity_date] =
                    (int) $row->daily_completed;
            }
        }

        $completedAssessments =
            (int) ($recommendationTotal->current_completed ?? 0);

        $previousCompletedAssessments =
            (int) ($recommendationTotal->previous_completed ?? 0);

        $periodRecommendationRows =
            (int) ($recommendationTotal->period_recommendation_rows ?? 0);

        $periodRecommendationCount = $periodRecommendationRows;

        $averageMatch =
            $recommendationTotal?->average_match === null
                ? null
                : round(
                    (float) $recommendationTotal->average_match,
                    1
                );

        $funnelCompleted =
            (int) ($recommendationTotal->funnel_completed ?? 0);

        $topMajors = collect($recommendationRows)
            ->filter(
                fn ($row) =>
                    (int) $row->is_date_total === 1
                    && (int) $row->is_major_total === 0
                    && (int) $row->current_result_rows > 0
            )
            ->sortByDesc('current_result_rows')
            ->take(4)
            ->values();

        /*
        |--------------------------------------------------------------------------
        | Funnel
        |--------------------------------------------------------------------------
        */

        $funnelStages = [
            [
                'label' => 'تسجيل طالب',
                'count' => $funnelTotal,
            ],
            [
                'label' => 'وجود ملف طالب',
                'count' => $funnelProfiles,
            ],
            [
                'label' => 'إجابات استبيان محفوظة',
                'count' => $funnelResponded,
            ],
            [
                'label' => 'تقييم مكتمل ونتائج مولّدة',
                'count' => $funnelCompleted,
            ],
        ];

        foreach ($funnelStages as &$stage) {
            $stage['percentage'] = $funnelTotal > 0
                ? round(
                    $stage['count'] / $funnelTotal * 100
                )
                : null;

            $stage['width'] = $stage['percentage'] ?? 0;
        }

        unset($stage);

        /*
        |--------------------------------------------------------------------------
        | Student profile summary / universities ranking
        |--------------------------------------------------------------------------
        */

        $profileSummaryRows = DB::select(
            'SELECT
                GROUPING(profile.current_university_id) AS is_total,
                profile.current_university_id,
                MAX(university.name) AS university_name,
                COUNT(*) AS total

             FROM student_profiles AS profile

             JOIN users AS profile_user
               ON profile_user.id = profile.user_id

             LEFT JOIN universities AS university
               ON university.id = profile.current_university_id

             WHERE profile_user.role = ?
               AND profile.created_at BETWEEN ? AND ?

             GROUP BY GROUPING SETS (
                (profile.current_university_id),
                ()
             )',
            [
                'student',
                $periodStart,
                $periodEnd,
            ]
        );

        $profileSummaryTotal = collect($profileSummaryRows)
            ->first(
                fn ($row) =>
                    (int) $row->is_total === 1
            );

        $periodProfiles =
            (int) ($profileSummaryTotal->total ?? 0);

        $topUniversities = collect($profileSummaryRows)
            ->filter(
                fn ($row) =>
                    (int) $row->is_total === 0
                    && $row->current_university_id !== null
                    && (int) $row->total > 0
            )
            ->sortByDesc('total')
            ->take(4)
            ->values();

        /*
        |--------------------------------------------------------------------------
        | Active scholarships
        |--------------------------------------------------------------------------
        */

        $activeScholarshipItems = DB::table(
            'scholarships AS scholarship'
        )
            ->leftJoin(
                'universities AS university',
                'university.id',
                '=',
                'scholarship.university_id'
            )
            ->where(
                'scholarship.is_active',
                true
            )
            ->select([
                'scholarship.id',
                'scholarship.title',
                'scholarship.university_id',
                'scholarship.discount_percentage',
                'scholarship.created_at',
                'university.name AS university_name',
            ])
            ->selectRaw(
                'COUNT(*) OVER() AS total_active'
            )
            ->orderByDesc(
                'scholarship.created_at'
            )
            ->limit(4)
            ->get();

        $activeScholarships =
            (int) ($activeScholarshipItems->first()->total_active ?? 0);

        /*
        |--------------------------------------------------------------------------
        | Popular tabs
        |--------------------------------------------------------------------------
        */

        $popularTabs = [
            'majors' => $topMajors
                ->map(
                    fn ($result) => [
                        'title' => $result->major_title,
                        'tag' => 'نتائج توصية محفوظة',
                        'count' => (int) $result->current_result_rows,
                    ]
                )
                ->values(),

            'universities' => $topUniversities
                ->map(
                    fn ($profile) => [
                        'title' =>
                            $profile->university_name
                            ?? 'جامعة محذوفة',
                        'tag' => 'ملفات طلاب مسجلة',
                        'count' => (int) $profile->total,
                    ]
                )
                ->values(),

            'opportunities' => $activeScholarshipItems
                ->map(
                    fn ($scholarship) => [
                        'title' => $scholarship->title,
                        'tag' =>
                            $scholarship->university_name
                            ?? 'منحة نشطة',
                        'count' =>
                            (float) $scholarship->discount_percentage
                            . '% تغطية',
                    ]
                )
                ->values(),
        ];

        /*
        |--------------------------------------------------------------------------
        | Daily new students
        |--------------------------------------------------------------------------
        */

        $dailyNewStudents = DB::table('users')
            ->selectRaw(
                'DATE(created_at) AS activity_date, COUNT(*) AS total'
            )
            ->where('role', 'student')
            ->whereBetween(
                'created_at',
                [$previousStart, $periodEnd]
            )
            ->groupByRaw('DATE(created_at)')
            ->pluck(
                'total',
                'activity_date'
            );

        $newStudents = 0;
        $previousNewStudents = 0;

        $periodStartDate =
            $periodStart->toDateString();

        $periodEndDate =
            $periodEnd->toDateString();

        $previousStartDate =
            $previousStart->toDateString();

        $previousEndDate =
            $previousEnd->toDateString();

        foreach ($dailyNewStudents as $date => $count) {
            $date = (string) $date;

            if (
                $date >= $periodStartDate
                && $date <= $periodEndDate
            ) {
                $newStudents += (int) $count;
            } elseif (
                $date >= $previousStartDate
                && $date <= $previousEndDate
            ) {
                $previousNewStudents += (int) $count;
            }
        }

        /*
        |--------------------------------------------------------------------------
        | Activity
        |--------------------------------------------------------------------------
        */

        $activityCounts = [
            $periodProfiles,
            $periodResponses,
            $periodRecommendationRows,
        ];

        $activityMaximum =
            max(1, ...$activityCounts);

        $activityItems = [
            [
                'label' => 'ملفات طلاب أُنشئت',
                'count' => $periodProfiles,
            ],
            [
                'label' => 'إجابات استبيان محفوظة',
                'count' => $periodResponses,
            ],
            [
                'label' => 'نتائج توصية مخزنة',
                'count' => $periodRecommendationRows,
            ],
        ];

        foreach ($activityItems as &$item) {
            $item['width'] = round(
                $item['count']
                / $activityMaximum
                * 100
            );
        }

        unset($item);

        $activityTotal =
            array_sum($activityCounts);

        /*
        |--------------------------------------------------------------------------
        | Latest students
        |--------------------------------------------------------------------------
        */

        $latestStudents = DB::select(
            'WITH latest_students AS (
                SELECT
                    id,
                    name,
                    email,
                    email_verified_at,
                    created_at

                FROM users

                WHERE role = ?

                ORDER BY created_at DESC

                LIMIT 4
             ),

             latest_profiles AS (
                SELECT DISTINCT ON (profile.user_id)
                    profile.user_id,
                    profile.current_university_id,
                    profile.current_major_id

                FROM student_profiles AS profile

                WHERE profile.user_id IN (
                    SELECT id
                    FROM latest_students
                )

                ORDER BY
                    profile.user_id,
                    profile.id DESC
             )

             SELECT
                student.id,
                student.name,
                student.email,
                student.email_verified_at,
                student.created_at,
                university.name AS university_name,
                major.title AS major_title

             FROM latest_students AS student

             LEFT JOIN latest_profiles AS profile
               ON profile.user_id = student.id

             LEFT JOIN universities AS university
               ON university.id = profile.current_university_id

             LEFT JOIN majors AS major
               ON major.id = profile.current_major_id

             ORDER BY student.created_at DESC',
            ['student']
        );

        /*
        |--------------------------------------------------------------------------
        | Growth chart
        |--------------------------------------------------------------------------
        */

        $chartDays = [];
        $studentSeries = [];
        $assessmentSeries = [];

        for (
            $day = $periodStart->startOfDay(),
            $lastDay = $periodEnd->startOfDay();

            $day->lessThanOrEqualTo($lastDay);

            $day = $day->addDay()
        ) {
            $date = $day->toDateString();

            $chartDays[] = $day;

            $studentSeries[] =
                (int) ($dailyNewStudents[$date] ?? 0);

            $assessmentSeries[] =
                (int) ($dailyAssessments[$date] ?? 0);
        }

        $chartMaximum =
            max(
                1,
                ...$studentSeries,
                ...$assessmentSeries
            );

        $studentPath = [];
        $assessmentPath = [];

        foreach (
            $chartDays as $index => $day
        ) {
            $x = count($chartDays) > 1
                ? round(
                    $index * 540
                    / (count($chartDays) - 1),
                    1
                )
                : 270;

            $studentY = round(
                170
                - (
                    $studentSeries[$index]
                    / $chartMaximum
                ) * 140,
                1
            );

            $assessmentY = round(
                170
                - (
                    $assessmentSeries[$index]
                    / $chartMaximum
                ) * 140,
                1
            );

            $studentPath[] =
                ($index === 0 ? 'M' : 'L')
                . $x
                . ','
                . $studentY;

            $assessmentPath[] =
                ($index === 0 ? 'M' : 'L')
                . $x
                . ','
                . $assessmentY;
        }

        $growth = [
            'students_line' =>
                implode(' ', $studentPath),

            'assessments_line' =>
                implode(' ', $assessmentPath),

            'students_area' =>
                'M0,180 '
                . implode(' ', $studentPath)
                . ' L540,180 Z',

            'assessments_area' =>
                'M0,180 '
                . implode(' ', $assessmentPath)
                . ' L540,180 Z',

            'first_label' =>
                $chartDays[0]->format('d/m'),

            'middle_label' =>
                $chartDays[
                    (int) floor(
                        (count($chartDays) - 1) / 2
                    )
                ]->format('d/m'),

            'last_label' =>
                end($chartDays)->format('d/m'),
        ];

        /*
        |--------------------------------------------------------------------------
        | View
        |--------------------------------------------------------------------------
        */

        return view(
            'admin.admin-dashboard',
            [
                'period' => $period,
                'periodLabel' => $periodLabel,
                'periodStart' => $periodStart,
                'periodEnd' => $periodEnd,
                'cohort' => $cohort,

                'totalStudents' => $totalStudents,
                'totalUsers' => $totalUsers,
                'activeUsers' => null,

                'newStudents' => $newStudents,
                'newStudentsTrend' =>
                    $trend(
                        $newStudents,
                        $previousNewStudents
                    ),

                'completedAssessments' =>
                    $completedAssessments,

                'completedAssessmentsTrend' =>
                    $trend(
                        $completedAssessments,
                        $previousCompletedAssessments
                    ),

                'activeScholarships' =>
                    $activeScholarships,

                'universityCount' =>
                    $universityCount,

                'majorCount' =>
                    $majorCount,

                'trainingCourseCount' =>
                    $trainingCourseCount,

                'funnelStages' =>
                    $funnelStages,

                'funnelTotal' =>
                    $funnelTotal,

                'topMajors' =>
                    $topMajors,

                'topUniversities' =>
                    $topUniversities,

                'activeScholarshipItems' =>
                    $activeScholarshipItems,

                'popularTabs' =>
                    $popularTabs,

                'activityItems' =>
                    $activityItems,

                'activityTotal' =>
                    $activityTotal,

                'averageMatch' =>
                    $averageMatch === null
                        ? null
                        : round(
                            (float) $averageMatch,
                            1
                        ),

                'periodRecommendationCount' =>
                    $periodRecommendationCount,

                'latestStudents' =>
                    $latestStudents,

                'growth' =>
                    $growth,
            ]
        );
    }



        public function reports()
    {
        $stats = [
            'students_count'     => \App\Models\User::where('role', 'student')->count(),
            'universities_count' => \App\Models\University::count(),
            'centers_count'      => \App\Models\Center::count(),
            'courses_count'      => \Illuminate\Support\Facades\DB::table('center_courses')->count(),
            'workshops_count'    => \Illuminate\Support\Facades\DB::table('workshops')->count(),
            'scholarships_count' => \App\Models\Scholarship::count(),
            'jobs_count'         => \App\Models\CareerJob::count(),
            'completed_surveys'  => \Illuminate\Support\Facades\DB::table('student_survey_responses')->distinct('user_id')->count('user_id'),
        ];

        return view('admin.admin-reports', compact('stats'));
    }
}

