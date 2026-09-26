<?php

namespace App\Http\Controllers\API;

use App\Http\Controllers\Controller;
use App\Models\AcademicInterest;

use App\Models\HighSchoolBranch;
use App\Models\University;
use App\Models\Major;

class LookupController extends Controller
{
    /**
     * جلب جميع فروع الثانوية العامة الفعالة
     */
    public function branches()
    {
        $branches = HighSchoolBranch::select('id', 'name')
            ->where('is_active', 'true')
            ->get();

        return response()->json([
            'status' => 'success',
            'data' => $branches
        ]);
    }

    /**
     * جلب قائمة الجامعات المتاحة
     */
    public function universities()
    {
        $universities = University::select('id', 'name')->get();

        return response()->json([
            'status' => 'success',
            'data' => $universities
        ]);
    }

    /**
     * جلب التخصصات المتاحة لجامعة محددة
     */
    public function universityMajors($id)
    {
        $university = University::find($id);

        if (!$university) {
            return response()->json([
                'status' => 'error',
                'message' => 'University not











                '
            ], 404);
        }

        $majors = Major::select('majors.id', 'majors.title')
            ->whereHas('deanshipFaculty', function ($query) use ($id) {
                $query->where('university_id', $id);
            })
            ->get();

        return response()->json([
            'status' => 'success',
            'data' => $majors
        ]);
    }


    /**
 * جلب قائمة الميول/المجالات الأكاديمية الفعالة
 */
public function inclinations()
{
    $inclinations = AcademicInterest::select('id', 'name', 'description')
        ->where('is_active', true)
        ->get();

    return response()->json([
        'status' => 'success',
        'data' => $inclinations
    ]);
}

<<<<<<< HEAD
        // جلب جميع الميول النشطة
        $allInterests = AcademicInterest::where('is_active', 'true')->get();

        // بناء استعلام التخصصات المؤهلة
        $majorsQuery = Major::query()
            ->with('psychometricProfile') // لجلب بيانات البصمة السيكومترية التي تحتوي على family_code
            ->whereHas('psychometricProfile'); // فقط التخصصات التي لها بصمة سيكومترية

        // فلتر المعدل: لا تظهر تخصصات بمعدل قبول أعلى من معدل الطالب
        if ($score !== null && $score > 0) {
            $majorsQuery->where('min_high_school_score', '<=', $score);
        }

        // فلتر نوع الدرجة: بكالوريوس أو دبلوم (إذا اختار الطالب "ليس لدي فكرة" يتم تجاوز هذا الفلتر)
        if ($degreeType && $degreeType !== 'not_sure') {
            $mappedDegree = $degreeType;
            if ($degreeType === 'bachelor') $mappedDegree = 'بكالوريوس';
            if ($degreeType === 'diploma') $mappedDegree = 'دبلوم';
            
            $majorsQuery->where(function ($dq) use ($mappedDegree) {
                $dq->where('degree_type', $mappedDegree);
                if ($mappedDegree === 'بكالوريوس') {
                    $dq->orWhere(function ($tq) {
                        $tq->whereNull('degree_type')->where('title', 'not like', '%دبلوم%');
                    });
                } elseif ($mappedDegree === 'دبلوم') {
                    $dq->orWhere(function ($tq) {
                        $tq->whereNull('degree_type')->where('title', 'like', '%دبلوم%');
                    });
                }
            });

            if ($mappedDegree === 'بكالوريوس') {
                $majorsQuery->where('title', 'not like', '%دبلوم%');
            } elseif ($mappedDegree === 'دبلوم') {
                $majorsQuery->where('title', 'not like', '%بكالوريوس%');
            }
        }

        // فلتر الفرع: التحقق من أن التخصص يقبل فرع الطالب
        if ($branchId) {
            $majorsQuery->where(function ($q) use ($branchId) {
                $q->whereHas('highSchoolBranches', function ($bq) use ($branchId) {
                    $bq->where('high_school_branches.id', $branchId);
                })->orWhereDoesntHave('highSchoolBranches');
            });
        }

        $eligibleMajors = $majorsQuery->get();

        // تجميع التخصصات حسب العائلة
        $majorsByFamily = $eligibleMajors->groupBy(function ($major) {
            return $major->psychometricProfile->family_code;
        });

        // فلترة الميول بحيث نرجع فقط الميول التي تحتوي على تخصصات مؤهلة، مع إضافة التخصصات كخاصية فرعية
        $filteredInterests = $allInterests->filter(function ($interest) use ($majorsByFamily) {
            return $majorsByFamily->has($interest->family_code);
        })->map(function ($interest) use ($majorsByFamily) {
            return [
                'id' => $interest->id,
                'name' => $interest->name,
                'family_code' => $interest->family_code,
                'majors' => $majorsByFamily->get($interest->family_code)->map(function ($major) {
                    return [
                        'id' => $major->id,
                        'title' => $major->title,
                        'degree_type' => $major->degree_type,
                        'min_high_school_score' => $major->min_high_school_score
                    ];
                })->values()
            ];
        })->values();

        return response()->json([
            'status' => 'success',
            'data' => $filteredInterests
        ]);
    }
=======
>>>>>>> 2ccdeef9d99d1901ee3aa9785faac96b323cb3d0
}

