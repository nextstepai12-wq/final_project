<?php

namespace App\Http\Controllers\University;

use App\Http\Controllers\Controller;
use App\Models\Deanship;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class BrowseDeanshipsController extends Controller
{
    public function index(Request $request)
    {
        $university = Auth::user()->university;

        $deanships = Deanship::where('university_id', $university->id)
            ->withCount('majors')
            ->get();

        return view('university.browse-deanships', compact('deanships'));
    }
public function majors(Deanship $deanship): JsonResponse
{
    $university = Auth::user()->university;

    if ($deanship->university_id !== $university->id) {
        return response()->json(['error' => 'غير مصرح'], 403);
    }

    $majors = $deanship->majors()
        ->with('currentStudyPlan:id,major_id,academic_year,version_label,total_credit_hours,status,is_current')
        ->select([
            'id',
            'title',
            'cover_image',
            'study_plan_image',
            'study_plan_file_url',

            'total_credit_hours',
            'min_high_school_score',
            'credit_hour_fee',
            'degree',
            'duration_years',
            'admission_rate',

            'description',
            'goals',
            'qualifications',

            'skills',
            'target_skills',
            'career_paths',
            'journey',
            'career_opportunities',
        ])
        ->get()
        ->map(function ($major) {
            return [
                'id' => $major->id,
                'title' => $major->title,

                'cover_image' => $major->cover_image,
                'study_plan_image' => $major->study_plan_image,
                'study_plan_file_url' => $major->study_plan_file_url,

                'total_credit_hours' => $major->total_credit_hours,
                'min_high_school_score' => $major->min_high_school_score,
                'credit_hour_fee' => $major->credit_hour_fee,
                'degree' => $major->degree,
                'duration_years' => $major->duration_years,
                'admission_rate' => $major->admission_rate,

                'description' => $major->description,
                'goals' => $major->goals,
                'qualifications' => $major->qualifications,

                'skills' => $major->skills,
                'target_skills' => $major->target_skills,
                'career_paths' => $major->career_paths,
                'journey' => $major->journey,
                'career_opportunities' => $major->career_opportunities,

                'study_plan_id' => $major->currentStudyPlan?->id,
                'study_plan_academic_year' => $major->currentStudyPlan?->academic_year,
                'study_plan_status' => $major->currentStudyPlan?->status,
            ];
        });

    return response()->json([
        'deanship' => [
            'id' => $deanship->id,
            'name' => $deanship->name,
        ],
        'majors' => $majors,
    ]);
}
}
