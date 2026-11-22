<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Http\Requests\Auth\LoginRequest;
use App\Http\Requests\Auth\RegisterRequest;
use App\Models\HighSchoolBranch;
use App\Models\StudentProfile;
use App\Models\University;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;

class WebAuthController extends Controller
{
    /*
    |--------------------------------------------------------------------------
    | Login
    |--------------------------------------------------------------------------
    */

    /**
     * عرض صفحة تسجيل الدخول
     */
    public function showLogin()
    {
        return view('auth.login');
    }

    /**
     * تنفيذ تسجيل الدخول
     */
    public function login(LoginRequest $request)
    {
        /*
        |--------------------------------------------------------------------------
        | التحقق من بيانات الدخول
        |--------------------------------------------------------------------------
        */

        if (!Auth::attempt($request->only('email', 'password'))) {
            return back()
                ->withErrors([
                    'email' => 'بيانات الدخول غير صحيحة.',
                ])
                ->onlyInput('email');
        }

        /*
        |--------------------------------------------------------------------------
        | حماية الجلسة
        |--------------------------------------------------------------------------
        */

        $request->session()->regenerate();

        $user = Auth::user();

        /*
        |--------------------------------------------------------------------------
        | إجبار المستخدم على تغيير كلمة المرور
        |--------------------------------------------------------------------------
        */

        if ($user->must_change_password) {
            return redirect()->route('change-password.show');
        }

        /*
        |--------------------------------------------------------------------------
        | تحديد الصفحة حسب نوع الحساب
        |--------------------------------------------------------------------------
        */

        switch ($user->role) {

            /*
            |--------------------------------------------------------------------------
            | الطالب
            |--------------------------------------------------------------------------
            */

            case 'student':

                /*
                | التحقق هل الطالب أكمل الاستبيان / الاختبار
                |
                | إذا لم يكمله → يذهب إلى صفحة الـ Quiz
                */

                $hasCompletedQuiz = $user->surveyResponses()->exists();

                if (!$hasCompletedQuiz) {
                    return redirect()->route('student.quiz');
                }

                /*
                | الطالب الجامعي والطالب الجديد كلاهما
                | role = student
                |
                | الفرق بينهما موجود في student_profiles.student_type
                */

                if ($user->profile?->student_type === 'home') {
                    return redirect()->route('home');
                }

                /*
                | الطالب الجديد
                */

                return redirect()->route('home');


            /*
            |--------------------------------------------------------------------------
            | حساب الجامعة
            |--------------------------------------------------------------------------
            */

            case 'university':
                return redirect()->route('university.dashboard');


            /*
            |--------------------------------------------------------------------------
            | حساب المركز
            |--------------------------------------------------------------------------
            */

            case 'center':
                return redirect()->route('center.dashboard');


            /*
            |--------------------------------------------------------------------------
            | حساب الأدمن
            |--------------------------------------------------------------------------
            */

            case 'admin':
                return redirect()->route('admin.admin-dashboard');



 /*
            |--------------------------------------------------------------------------
            | حساب الادمن للمنح
            |--------------------------------------------------------------------------
            */

         case 'scholarship_admin':
                return redirect()->route('scholarship-admin.create');




            /*
            |--------------------------------------------------------------------------
            | نوع حساب غير معروف
            |--------------------------------------------------------------------------
            */

            default:

                Auth::logout();

                $request->session()->invalidate();
                $request->session()->regenerateToken();

                return redirect()
                    ->route('login')
                    ->withErrors([
                        'email' => 'نوع الحساب غير معروف.',
                    ]);
        }
    }


    /*
    |--------------------------------------------------------------------------
    | Register
    |--------------------------------------------------------------------------
    */

    /**
     * عرض صفحة إنشاء حساب الطالب
     */
    public function showRegister()
    {
        $branches = HighSchoolBranch::where('is_active', true)->get();

        $universities = University::all();

        return view('auth.register', compact(
            'branches',
            'universities'
        ));
    }

    /**
     * إنشاء حساب طالب جديد
     *
     * التسجيل العام متاح للطلاب فقط.
     */
    public function register(RegisterRequest $request)
    {
        try {

            DB::beginTransaction();

            /*
            |--------------------------------------------------------------------------
            | إنشاء المستخدم
            |--------------------------------------------------------------------------
            */

            $user = User::create([
                'name' => $request->name,
                'email' => $request->email,
                'password' => Hash::make($request->password),
                'role' => 'student',
            ]);

            /*
            |--------------------------------------------------------------------------
            | بيانات الملف الشخصي
            |--------------------------------------------------------------------------
            */

            $profileData = [
                'user_id' => $user->id,
                'student_type' => $request->student_type,
                'phone' => $request->phone,
                'city' => $request->city,
            ];

            /*
            |--------------------------------------------------------------------------
            | طالب جديد
            |--------------------------------------------------------------------------
            */

            if ($request->student_type === 'new_student') {

                $profileData['high_school_branch_id'] =
                    $request->high_school_branch_id;

                $profileData['high_school_score'] =
                    $request->high_school_score;
            }

            /*
            |--------------------------------------------------------------------------
            | طالب جامعي
            |--------------------------------------------------------------------------
            */

            elseif ($request->student_type === 'university_student') {

                $profileData['current_university_id'] =
                    $request->university_id;

                $profileData['current_major_id'] =
                    $request->major_id;

                $profileData['academic_level'] =
                    $request->academic_level;

                $profileData['gpa'] =
                    $request->gpa;
            }

            /*
            |--------------------------------------------------------------------------
            | إنشاء Student Profile
            |--------------------------------------------------------------------------
            */

            StudentProfile::create($profileData);

            /*
            |--------------------------------------------------------------------------
            | تأكيد العملية
            |--------------------------------------------------------------------------
            */

            DB::commit();

            /*
            |--------------------------------------------------------------------------
            | مهم:
            | لا يتم تسجيل الدخول تلقائيًا بعد التسجيل
            |--------------------------------------------------------------------------
            */

            return redirect()
                ->route('login')
                ->with(
                    'success',
                    'تم إنشاء الحساب بنجاح، يمكنك الآن تسجيل الدخول.'
                );

        } catch (\Exception $e) {

            DB::rollBack();

            return back()
                ->with(
                    'error',
                    'حدث خطأ أثناء إنشاء الحساب: ' . $e->getMessage()
                )
                ->withInput();
        }
    }


    /*
    |--------------------------------------------------------------------------
    | Logout
    |--------------------------------------------------------------------------
    */

    /**
     * تسجيل الخروج لجميع أنواع الحسابات
     *
     * بعد تسجيل الخروج يتم تحويل المستخدم إلى الصفحة الرئيسية.
     */
    public function logout(Request $request)
    {
        Auth::logout();

        /*
        | حذف بيانات الجلسة الحالية
        */

        $request->session()->invalidate();

        /*
        | إنشاء CSRF Token جديد
        */

        $request->session()->regenerateToken();

        /*
        | العودة إلى الصفحة الرئيسية
        */

        return redirect()->route('home');
    }


    /*
    |--------------------------------------------------------------------------
    | Change Password
    |--------------------------------------------------------------------------
    */

    /**
     * عرض صفحة تغيير كلمة المرور
     */
    public function showChangePassword()
    {
        return view('auth.change-password');
    }

    /**
     * تغيير كلمة المرور
     */
    public function changePassword(Request $request)
    {
        /*
        |--------------------------------------------------------------------------
        | التحقق من كلمة المرور الجديدة
        |--------------------------------------------------------------------------
        */

        $request->validate([
            'password' => [
                'required',
                'confirmed',
                'min:8',
            ],
        ]);

        $user = Auth::user();

        /*
        |--------------------------------------------------------------------------
        | تحديث كلمة المرور
        |--------------------------------------------------------------------------
        */

        $user->update([
            'password' => Hash::make($request->password),
            'must_change_password' => false,
        ]);

        /*
        |--------------------------------------------------------------------------
        | بعد تغيير كلمة المرور
        |--------------------------------------------------------------------------
        */

        switch ($user->role) {

            case 'student':

                /*
                | بعد تغيير كلمة المرور نطبق نفس منطق الطالب
                */

                $hasCompletedQuiz = $user->surveyResponses()->exists();

                if (!$hasCompletedQuiz) {
                    return redirect()->route('pages.quiz');
                }

                if ($user->profile?->student_type === 'university_student') {
                    return redirect()->route('student.university.dashboard');
                }

                return redirect()->route('student.dashboard');


            case 'university':
                return redirect()
                    ->route('university.dashboard')
                    ->with('success', 'تم تغيير كلمة المرور بنجاح');


            case 'center':
                return redirect()
                    ->route('center.dashboard')
                    ->with('success', 'تم تغيير كلمة المرور بنجاح');


            case 'admin':
                return redirect()
                    ->route('admin.dashboard')
                    ->with('success', 'تم تغيير كلمة المرور بنجاح');


            default:
                return redirect()
                    ->route('home')
                    ->with('success', 'تم تغيير كلمة المرور بنجاح');
        }
    }




/*
    |--------------------------------------------------------------------------
    | Forgot Password
    |--------------------------------------------------------------------------
    */

    /**
     * عرض صفحة نسيت كلمة المرور
     */
    public function showForgotPassword()
    {
        return view('auth.forgot-password');
    }

    /**
     * إرسال رابط إعادة ضبط كلمة المرور
     */
    public function sendResetLink(Request $request)
    {
        $request->validate([
            'email' => 'required|email|exists:users,email',
        ], [
            'email.required' => 'يرجى إدخال البريد الإلكتروني.',
            'email.email' => 'صيغة البريد الإلكتروني غير صحيحة.',
            'email.exists' => 'البريد الإلكتروني غير مسجل لدينا.',
        ]);

        // يمكنك إضافة منطق إرسال البريد هنا (مثل Password::sendResetLink)

        return back()->with('status', 'تم إرسال رابط إعادة ضبط كلمة المرور إلى بريدك الإلكتروني.');
    }







}
