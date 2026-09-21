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
        $interests = AcademicInterest::where('is_active', 'true')->orderBy('name')->get();
        $branches = HighSchoolBranch::where('is_active', 'true')->orderBy('name')->get();
        $universities = University::orderBy('name')->get();
        $majors = Major::with(['faculty', 'deanship'])->orderBy('title')->get();

        return view('student.settings', compact('user', 'interests', 'branches', 'universities', 'majors'));
    }

    public function update(Request $request)
    {
        $user = Auth::user();

        $data = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'email', 'max:255', Rule::unique('users', 'email')->ignore($user->id)],
            'birth_date' => ['nullable', 'date', 'before_or_equal:today'],
            'phone' => ['nullable', 'string', 'max:50'],
            'gender' => ['nullable', Rule::in(['male', 'female'])],
            'city' => ['nullable', 'string', 'max:100'],
            'high_school_score' => ['nullable', 'numeric', 'between:0,100'],
            'graduation_year' => ['nullable', 'integer', 'between:1900,2200'],
            'high_school_branch_id' => ['nullable', 'exists:high_school_branches,id'],
            'preferred_degree_type' => ['nullable', Rule::in(['bachelor', 'diploma', 'not_sure'])],
            'current_university_id' => ['nullable', 'exists:universities,id'],
            'current_major_id' => ['nullable', 'exists:majors,id'],
            'academic_level' => ['nullable', 'string', 'max:50'],
            'gpa' => ['nullable', 'numeric', 'between:0,100'],
            'academic_interests' => ['nullable', 'array'],
            'academic_interests.*' => ['integer', 'exists:academic_interests,id'],
            'avatar' => ['nullable', 'image', 'mimes:jpg,jpeg,png', 'max:2048'],
        ]);

        $user->update([
            'name' => $data['name'],
            'email' => $data['email'],
        ]);

        $profile = $user->profile()->firstOrCreate(['user_id' => $user->id]);
        $profile->birth_date = $data['birth_date'] ?? null;
        $profile->phone = $data['phone'] ?? null;
        $profile->gender = $data['gender'] ?? null;
        $profile->city = $data['city'] ?? null;
        $profile->high_school_score = $data['high_school_score'] ?? null;
        $profile->graduation_year = $data['graduation_year'] ?? null;
        $profile->high_school_branch_id = $data['high_school_branch_id'] ?? null;
        if (isset($data['preferred_degree_type'])) {
            $profile->preferred_degree_type = $data['preferred_degree_type'];
        }
        $profile->current_university_id = $data['current_university_id'] ?? null;
        $profile->current_major_id = $data['current_major_id'] ?? null;
        $profile->academic_level = $data['academic_level'] ?? null;
        $profile->gpa = $data['gpa'] ?? null;

        if ($request->hasFile('avatar')) {
            $profile->avatar_path = $request->file('avatar')->store('student-avatars', 'public');
        }

        $profile->save();
        $user->academicInterests()->sync($data['academic_interests'] ?? []);

        return back()->with('success', 'تم حفظ التغييرات بنجاح.');
    }

    public function updatePassword(Request $request)
    {
        $request->validate([
            'current_password' => ['required', 'current_password'],
            'password' => ['required', 'string', 'min:6', 'confirmed'],
        ]);

        Auth::user()->update(['password' => Hash::make($request->password)]);

        return back()->with('password_success', 'تم تغيير كلمة المرور بنجاح.');
    }
}
