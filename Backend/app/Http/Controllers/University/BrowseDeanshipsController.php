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

        $majors = $deanship->majors()->select([
            'id',
            'title',
            'cover_image',
            'study_plan_image',
            'study_plan_file_url',
            'total_credit_hours',
            'description',
        ])->get();

        return response()->json([
            'deanship' => [
                'id'   => $deanship->id,
                'name' => $deanship->name,
            ],
            'majors' => $majors,
        ]);
    }
}
