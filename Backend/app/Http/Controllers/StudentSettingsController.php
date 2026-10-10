<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rule;
use App\Models\AcademicInterest;
use App\Models\HighSchoolBranch;
use App\Models\Major;
use App\Models\University;

class StudentSettingsController extends Controller
{
    public function edit()
    {
        $user = Auth::user()->load('profile', 'academicInterests');

        $interests = AcademicInterest::where('is_active', true)
            ->orderBy('name')
            ->get();

        $branches = HighSchoolBranch::where('is_active', true)
            ->orderBy('name')
            ->get();

        $universities = University::orderBy('name')->get();

        $majors = Major::with(['faculty', 'deanship'])
            ->orderBy('title')
            ->get();

        return view('student.settings', compact(
            'user',
            'interests',
            'branches',
            'universities',
            'majors'
        ));
    }

    public function update(Request $request)
    {
        $user = Auth::user();

        $data = $request->validate([
            // =========================
            // Basic User Information
            // =========================
            'name' => ['required', 'string', 'max:255'],
'current_year' => ['nullable', 'integer', 'between:1,6'],
'current_semester' => ['nullable', 'integer', 'between:1,3'],
            'username' => [
                'nullable',
                'string',
                'max:100',
                Rule::unique('users', 'username')->ignore($user->id),
            ],

            'email' => [
                'required',
                'email',
                'max:255',
                Rule::unique('users', 'email')->ignore($user->id),
            ],

            // =========================
            // Personal Information
            // =========================
            'birth_date' => [
                'nullable',
                'date',
                'before_or_equal:today',
            ],

            'phone' => [
                'nullable',
                'string',
                'max:50',
            ],

            'gender' => [
                'nullable',
                Rule::in(['male', 'female']),
            ],

            'city' => [
                'nullable',
                'string',
                'max:100',
            ],

            // =========================
            // High School Information
            // =========================
            'high_school_name' => [
                'nullable',
                'string',
                'max:255',
            ],

            'high_school_score' => [
                'nullable',
                'numeric',
                'between:0,100',
            ],

            'graduation_year' => [
                'nullable',
                'integer',
                'between:1900,2200',
            ],

            'high_school_branch_id' => [
                'nullable',
                'exists:high_school_branches,id',
            ],

            // =========================
            // University Information
            // =========================
            'preferred_degree_type' => [
                'nullable',
                Rule::in(['bachelor', 'diploma', 'not_sure']),
            ],

            'current_university_id' => [
                'nullable',
                'exists:universities,id',
            ],

            'current_major_id' => [
                'nullable',
                'exists:majors,id',
            ],

            'academic_level' => [
                'nullable',
                'string',
                'max:50',
            ],

            'gpa' => [
                'nullable',
                'numeric',
                'between:0,100',
            ],

            // =========================
            // Bio
            // =========================
            'bio' => [
                'nullable',
                'string',
                'max:2000',
            ],

            // =========================
            // Academic Interests
            // =========================
            'academic_interests' => [
                'nullable',
                'array',
            ],

            'academic_interests.*' => [
                'integer',
                'exists:academic_interests,id',
            ],

            // =========================
            // Avatar
            // =========================
            'avatar' => [
                'nullable',
                'image',
                'mimes:jpg,jpeg,png',
                'max:2048',
            ],
        ]);

        /*
        |--------------------------------------------------------------------------
        | Update User
        |--------------------------------------------------------------------------
        */

        $user->update([
            'name' => $data['name'],
            'email' => $data['email'],
            'username' => $data['username'] ?? null,
        ]);

        /*
        |--------------------------------------------------------------------------
        | Update Student Profile
        |--------------------------------------------------------------------------
        */

        $profile = $user->profile()->firstOrCreate([
            'user_id' => $user->id,
        ]);

        $profile->birth_date = $data['birth_date'] ?? null;
        $profile->phone = $data['phone'] ?? null;
        $profile->gender = $data['gender'] ?? null;
        $profile->city = $data['city'] ?? null;

        // High School
        $profile->high_school_name = $data['high_school_name'] ?? null;
        $profile->high_school_score = $data['high_school_score'] ?? null;
        $profile->graduation_year = $data['graduation_year'] ?? null;
        $profile->high_school_branch_id = $data['high_school_branch_id'] ?? null;

        // University / Academic
        $profile->preferred_degree_type = $data['preferred_degree_type'] ?? null;
        $profile->current_university_id = $data['current_university_id'] ?? null;
        $profile->current_major_id = $data['current_major_id'] ?? null;
        $profile->academic_level = $data['academic_level'] ?? null;
        $profile->current_year = $data['current_year'] ?? null;
$profile->current_semester = $data['current_semester'] ?? null;
        $profile->gpa = $data['gpa'] ?? null;

        // Bio
        $profile->bio = $data['bio'] ?? null;

        /*
        |--------------------------------------------------------------------------
        | Avatar
        |--------------------------------------------------------------------------
        */

        if ($request->hasFile('avatar')) {
            $profile->avatar_path = $request
                ->file('avatar')
                ->store('student-avatars', 'public');
        }

        $profile->save();

        /*
        |--------------------------------------------------------------------------
        | Academic Interests
        |--------------------------------------------------------------------------
        */

        $user->academicInterests()->sync(
            $data['academic_interests'] ?? []
        );

        /*
        |--------------------------------------------------------------------------
        | Success
        |--------------------------------------------------------------------------
        */

        return back()->with(
            'success',
            'تم حفظ التغييرات بنجاح.'
        );
    }

    public function updatePassword(Request $request)
    {
        $request->validate([
            'current_password' => [
                'required',
                'current_password',
            ],

            'password' => [
                'required',
                'string',
                'min:6',
                'confirmed',
            ],
        ]);

        Auth::user()->update([
            'password' => Hash::make($request->password),
        ]);

        return back()->with(
            'password_success',
            'تم تغيير كلمة المرور بنجاح.'
        );
    }
}
