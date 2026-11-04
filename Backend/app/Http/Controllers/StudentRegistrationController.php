<?php

namespace App\Http\Controllers;

use App\Models\Major;
use App\Models\StudentProfile;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;
use Illuminate\Validation\ValidationException;

class StudentRegistrationController extends Controller
{
    /**
     * تأكيد التسجيل (الجامعة + التخصص + الرقم الجامعي) مرة واحدة فقط.
     */
    public function confirm(Request $request)
    {
        $profile = StudentProfile::firstOrCreate(['user_id' => $request->user()->id]);

        // فحص مبكر: مؤكد من قبل
        if ($profile->registration_confirmed_at) {
            return response()->json([
                'message' => 'لقد قمت بتأكيد تسجيلك مسبقاً ولا يمكن تغييره. للتعديل تواصل مع الدعم.',
            ], 409);
        }

        $data = $request->validate([
            'university_id'  => ['required', 'integer', 'exists:universities,id'],
            'major_id'       => ['required', 'integer', 'exists:majors,id'],
            'student_number' => [
                'required', 'string', 'max:30', 'regex:/^[A-Za-z0-9\-]+$/',
                Rule::unique('student_profiles', 'student_number')->ignore($profile->id),
            ],
        ], [
            'student_number.required' => 'أدخل رقمك الجامعي.',
            'student_number.regex'    => 'الرقم الجامعي يجب أن يحتوي أرقاماً وحروفاً إنجليزية فقط.',
            'student_number.unique'   => 'هذا الرقم الجامعي مسجّل لطالب آخر.',
        ]);

        $major = Major::with(['deanship:id,university_id', 'faculty:id,university_id'])
            ->findOrFail($data['major_id']);
        $majorUniId = $major->faculty?->university_id ?? $major->deanship?->university_id;

        if ((int) $majorUniId !== (int) $data['university_id']) {
            throw ValidationException::withMessages([
                'major_id' => ['هذا التخصص غير تابع للجامعة المختارة.'],
            ]);
        }

        // الحفظ داخل transaction مع قفل لمنع الضغط المزدوج
        $result = DB::transaction(function () use ($profile, $data) {
            $locked = StudentProfile::whereKey($profile->id)->lockForUpdate()->first();

            if ($locked->registration_confirmed_at) {
                return null;
            }

            $locked->current_university_id     = $data['university_id'];
            $locked->current_major_id          = $data['major_id'];
            $locked->student_number            = trim($data['student_number']);
            $locked->registration_confirmed_at = now();
            $locked->save();

            return $locked;
        });

        if (!$result) {
            return response()->json([
                'message' => 'لقد قمت بتأكيد تسجيلك مسبقاً ولا يمكن تغييره. للتعديل تواصل مع الدعم.',
            ], 409);
        }

        return response()->json([
            'message'        => 'تم تأكيد التسجيل بنجاح.',
            'student_number' => $result->student_number,
        ]);
    }
}
