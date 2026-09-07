<?php

namespace App\Http\Controllers;

use Illuminate\Support\Facades\Auth;

class StudentProfileController extends Controller
{
    public function show()
    {
        $user = Auth::user()->load([
            'profile.highSchoolBranch',
            'profile.currentUniversity',
            'profile.currentMajor',
            'academicInterests',
        ]);

        return view('student.profile', compact('user'));
    }
}
