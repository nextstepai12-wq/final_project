<?php

namespace App\Http\Controllers;

use App\Models\Major;
use App\Models\StudentProfile;
use App\Models\University;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

class StudentRegistrationController extends Controller
{
    /**
     * حفظ الجامعة والتخصص بعد تأكيد الطالب اختياره.
     */
    public function confirm(Request $request)
    {
        $validated = $request->validate([
            'university_id' => [
                'required',
                'integer',
                'exists:universities,id',
            ],
            'major_id' => [
                'required',
                'integer',
                'exists:majors,id',
            ],
        ], [
            'university_id.required' => 'يرجى اختيار الجامعة.',
            'university_id.exists' => 'الجامعة المختارة غير موجودة.',
            'major_id.required' => 'يرجى اختيار التخصص.',
            'major_id.exists' => 'التخصص المختار غير موجود.',
        ]);

        $universityId = (int) $validated['university_id'];
        $majorId = (int) $validated['major_id'];

        // التحقق أن التخصص تابع للجامعة المختارة
        $majorBelongsToUniversity = Major::query()
            ->whereKey($majorId)
            ->whereHas('deanship', function ($query) use ($universityId) {
                $query->where('university_id', $universityId)
                    ->orWhereHas('faculty', function ($facultyQuery) use ($universityId) {
                        $facultyQuery->where('university_id', $universityId);
                    });
            })
            ->exists();

        if (! $majorBelongsToUniversity) {
            throw ValidationException::withMessages([
                'major_id' => 'التخصص المختار لا يتبع الجامعة المحددة.',
            ]);
        }

        DB::transaction(function () use ($universityId, $majorId) {
            $user = Auth::user();

            $profile = StudentProfile::firstOrNew([
                'user_id' => $user->id,
            ]);

            $profile->student_type = 'university_student';
            $profile->current_university_id = $universityId;
            $profile->current_major_id = $majorId;

            $profile->save();
        });

        return redirect()
            ->route('student.study-plan-view')
            ->with('success', 'تم تأكيد الجامعة والتخصص وحفظ بياناتك بنجاح.');
    }
}
