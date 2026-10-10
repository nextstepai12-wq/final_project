<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\HighSchoolBranch;
use App\Models\Major;
use App\Models\StudentProfile;
use App\Models\University;
use App\Models\User;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Mail;
use Illuminate\Validation\Rule;
use Illuminate\Validation\ValidationException;

class AdminStudentManagementController extends Controller
{
    public function index(Request $request)
    {
        $monthStart = now()->startOfMonth();
        $nextMonth = $monthStart->copy()->addMonth();
        $previousMonth = $monthStart->copy()->subMonth();

        $stats = User::query()
            ->where('role', 'student')
            ->selectRaw(
                'COUNT(*) AS total,
                 COUNT(*) FILTER (WHERE email_verified_at IS NOT NULL) AS verified,
                 COUNT(*) FILTER (WHERE email_verified_at IS NULL) AS unverified,
                 COUNT(*) FILTER (WHERE created_at >= ? AND created_at < ?) AS new_this_month,
                 COUNT(*) FILTER (WHERE created_at >= ? AND created_at < ?) AS new_previous_month',
                [$monthStart, $nextMonth, $previousMonth, $monthStart]
            )
            ->first();

        $newThisMonth = (int) $stats->new_this_month;
        $newPreviousMonth = (int) $stats->new_previous_month;
        $newTrend = $newPreviousMonth > 0
            ? round(($newThisMonth - $newPreviousMonth) / $newPreviousMonth * 100, 1)
            : null;

        $students = $this->studentQuery($request)
            ->select(['id', 'name', 'email', 'email_verified_at', 'must_change_password', 'created_at'])
            ->with([
                'studentProfile:id,user_id,student_type,high_school_branch_id,current_university_id,current_major_id,phone',
                'studentProfile.highSchoolBranch:id,name',
                'studentProfile.currentUniversity:id,name',
                'studentProfile.currentMajor:id,title',
                'topRecommendation:id,user_id,major_id,match_percentage',
            ])
            ->orderByDesc('created_at')
            ->paginate(10)
            ->withQueryString();

        return view('admin.admin-student-management', [
            'students' => $students,
            'universities' => University::query()->orderBy('name')->get(['id', 'name']),
            'majors' => Major::query()->orderBy('title')->get(['id', 'title']),
            'highSchoolBranches' => HighSchoolBranch::query()->where('is_active', true)->orderBy('name')->get(['id', 'name']),
            'studentTotal' => (int) $stats->total,
            'verifiedTotal' => (int) $stats->verified,
            'unverifiedTotal' => (int) $stats->unverified,
            'newThisMonth' => $newThisMonth,
            'newTrend' => $newTrend,
            'academicYear' => now()->month >= 7
                ? now()->year . '/' . (now()->year + 1)
                : (now()->year - 1) . '/' . now()->year,
        ]);
    }

    public function show(User $student)
    {
        abort_unless($student->role === 'student', 404);

        $student->load([
            'studentProfile:id,user_id,student_type,high_school_score,high_school_branch_id,current_university_id,current_major_id,academic_level,gpa,phone',
        ]);

        return response()->json([
            'id' => $student->id,
            'name' => $student->name,
            'email' => $student->email,
            'email_verified' => $student->email_verified_at !== null,
            'must_change_password' => (bool) $student->must_change_password,
            'profile' => $student->studentProfile,
        ]);
    }

    public function store(Request $request)
    {
        $validated = $this->validateStudent($request, true);

        $student = DB::transaction(function () use ($validated) {
            $student = User::create([
                'name' => $validated['name'],
                'email' => $validated['email'],
                'password' => Hash::make($validated['password']),
                'role' => 'student',
                'must_change_password' => true,
            ]);

            $student->studentProfile()->create($this->profileAttributes($validated));

            return $student;
        });

        return response()->json(['message' => 'تم إنشاء حساب الطالب.', 'id' => $student->id], 201);
    }

    public function update(Request $request, User $student)
    {
        abort_unless($student->role === 'student', 404);
        $validated = $this->validateStudent($request, false, $student);

        DB::transaction(function () use ($student, $validated) {
            $student->update([
                'name' => $validated['name'],
                'email' => $validated['email'],
            ]);

            $student->studentProfile()->updateOrCreate(
                ['user_id' => $student->id],
                $this->profileAttributes($validated)
            );
        });

        return response()->json(['message' => 'تم تحديث بيانات الطالب.']);
    }

    public function destroy(User $student)
    {
        abort_unless($student->role === 'student', 404);
        $this->assertStudentsDeletable([$student->id]);

        $student->delete();

        return response()->json(['message' => 'تم حذف حساب الطالب وبياناته التابعة وفق قيود قاعدة البيانات.']);
    }

    public function bulkDestroy(Request $request)
    {
        $studentIds = $this->validatedStudentIds($request);
        $this->assertStudentsDeletable($studentIds);

        $deleted = DB::transaction(fn () => User::query()
            ->where('role', 'student')
            ->whereIn('id', $studentIds)
            ->delete());

        return response()->json(['message' => 'تم حذف الطلاب المحددين.', 'deleted' => $deleted]);
    }

    public function bulkPasswordChange(Request $request)
    {
        $studentIds = $this->validatedStudentIds($request);
        $validated = $request->validate([
            'must_change_password' => ['required', 'boolean'],
        ]);

        $updated = User::query()
            ->where('role', 'student')
            ->whereIn('id', $studentIds)
            ->update(['must_change_password' => $validated['must_change_password']]);

        return response()->json(['message' => 'تم تحديث إعداد تغيير كلمة المرور.', 'updated' => $updated]);
    }

    public function message(Request $request)
    {
        $studentIds = $this->validatedStudentIds($request);
        $validated = $request->validate([
            'subject' => ['required', 'string', 'max:200'],
            'body' => ['required', 'string', 'max:10000'],
        ]);

        $sent = 0;
        User::query()
            ->where('role', 'student')
            ->whereIn('id', $studentIds)
            ->select(['id', 'email'])
            ->chunkById(100, function ($students) use ($validated, &$sent) {
                foreach ($students as $student) {
                    Mail::raw($validated['body'], function ($mail) use ($student, $validated) {
                        $mail->to($student->email)->subject($validated['subject']);
                    });
                    $sent++;
                }
            });

        return response()->json(['message' => 'تم إرسال البريد للطلاب المحددين.', 'sent' => $sent]);
    }

    public function export(Request $request)
    {
        $validated = $request->validate([
            'format' => ['required', Rule::in(['csv'])],
            'selected_only' => ['sometimes', 'boolean'],
            'student_ids' => ['required_if:selected_only,1', 'array', 'min:1', 'max:1000'],
            'student_ids.*' => ['required', 'integer', 'distinct', 'exists:users,id'],
        ]);

        $query = $this->studentQuery($request);
        if (($validated['selected_only'] ?? false) && ! empty($validated['student_ids'])) {
            $studentIds = array_map('intval', $validated['student_ids']);
            if (User::query()->where('role', 'student')->whereIn('id', $studentIds)->count() !== count($studentIds)) {
                throw ValidationException::withMessages(['student_ids' => 'تتضمن القائمة حسابًا غير تابع لطالب.']);
            }
            $query->whereIn('id', $studentIds);
        }

        $query->with([
            'studentProfile.highSchoolBranch:id,name',
            'studentProfile.currentUniversity:id,name',
            'studentProfile.currentMajor:id,title',
            'topRecommendation:id,user_id,major_id,match_percentage',
        ])->orderBy('id');

        return response()->streamDownload(function () use ($query) {
            $output = fopen('php://output', 'w');
            fwrite($output, "\xEF\xBB\xBF");
            fputcsv($output, ['ID', 'Name', 'Email', 'Stage', 'Institution', 'Major', 'AI Match', 'Email Verified', 'Registered At']);

            $query->chunkById(500, function ($students) use ($output) {
                foreach ($students as $student) {
                    $profile = $student->studentProfile;
                    $institution = $profile?->student_type === 'new_student'
                        ? $profile->highSchoolBranch?->name
                        : $profile?->currentUniversity?->name;
                    fputcsv($output, [
                        $student->id,
                        $student->name,
                        $student->email,
                        $profile?->student_type,
                        $institution,
                        $profile?->currentMajor?->title,
                        $student->topRecommendation?->match_percentage,
                        $student->email_verified_at ? 'verified' : 'unverified',
                        $student->created_at,
                    ]);
                }
            });

            fclose($output);
        }, 'admin-students.csv', ['Content-Type' => 'text/csv; charset=UTF-8']);
    }

    private function studentQuery(Request $request): Builder
    {
        $query = User::query()->where('role', 'student');
        $search = trim((string) $request->query('search', ''));

        if ($search !== '') {
            $search = addcslashes($search, '%_\\');
            $query->where(function (Builder $students) use ($search) {
                $students->where('name', 'ilike', "%{$search}%")
                    ->orWhere('email', 'ilike', "%{$search}%")
                    ->orWhereHas('studentProfile', fn (Builder $profile) => $profile->where('phone', 'ilike', "%{$search}%"))
                    ->orWhereHas('studentProfile.currentUniversity', fn (Builder $university) => $university->where('name', 'ilike', "%{$search}%"))
                    ->orWhereHas('studentProfile.highSchoolBranch', fn (Builder $branch) => $branch->where('name', 'ilike', "%{$search}%"))
                    ->orWhereHas('studentProfile.currentMajor', fn (Builder $major) => $major->where('title', 'ilike', "%{$search}%"));
            });
        }

        $stage = $request->query('stage');
        if (in_array($stage, ['new_student', 'university_student'], true)) {
            $query->whereHas('studentProfile', fn (Builder $profile) => $profile->where('student_type', $stage));
        }

        match ($request->query('email_status')) {
            'verified' => $query->whereNotNull('email_verified_at'),
            'unverified' => $query->whereNull('email_verified_at'),
            default => null,
        };

        $universityId = filter_var($request->query('university_id'), FILTER_VALIDATE_INT);
        if ($universityId) {
            $query->whereHas('studentProfile', fn (Builder $profile) => $profile->where('current_university_id', $universityId));
        }

        $majorId = filter_var($request->query('major_id'), FILTER_VALIDATE_INT);
        if ($majorId) {
            $query->whereHas('studentProfile', fn (Builder $profile) => $profile->where('current_major_id', $majorId));
        }

        return $query;
    }

    private function validateStudent(Request $request, bool $creating, ?User $student = null): array
    {
        $emailRule = Rule::unique('users', 'email');
        if ($student) {
            $emailRule->ignore($student->id);
        }

        $rules = [
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'string', 'email', 'max:255', $emailRule],
            'student_type' => ['required', Rule::in(['new_student', 'university_student'])],
            'phone' => ['nullable', 'string', 'max:50'],
            'university_id' => ['nullable', 'required_if:student_type,university_student', 'exists:universities,id'],
            'major_id' => ['nullable', 'required_if:student_type,university_student', 'exists:majors,id'],
            'high_school_branch_id' => ['nullable', 'required_if:student_type,new_student', Rule::exists('high_school_branches', 'id')->where('is_active', true)],
            'high_school_score' => [$creating ? 'required_if:student_type,new_student' : 'nullable', 'nullable', 'numeric', 'min:50', 'max:100'],
            'academic_level' => ['nullable', 'string', 'max:50'],
            'gpa' => ['nullable', 'numeric', 'min:0', 'max:4'],
        ];

        if ($creating) {
            $rules['password'] = ['required', 'string', 'min:8', 'confirmed'];
        }

        return $request->validate($rules);
    }

    private function profileAttributes(array $validated): array
    {
        $isUniversityStudent = $validated['student_type'] === 'university_student';

        return [
            'student_type' => $validated['student_type'],
            'phone' => $validated['phone'] ?? null,
            'current_university_id' => $isUniversityStudent ? $validated['university_id'] : null,
            'current_major_id' => $isUniversityStudent ? $validated['major_id'] : null,
            'high_school_branch_id' => $isUniversityStudent ? null : $validated['high_school_branch_id'],
            'high_school_score' => $isUniversityStudent ? null : ($validated['high_school_score'] ?? null),
            'academic_level' => $isUniversityStudent ? ($validated['academic_level'] ?? null) : null,
            'gpa' => $isUniversityStudent ? ($validated['gpa'] ?? null) : null,
        ];
    }

    private function validatedStudentIds(Request $request): array
    {
        $validated = $request->validate([
            'student_ids' => ['required', 'array', 'min:1', 'max:1000'],
            'student_ids.*' => ['required', 'integer', 'distinct', 'exists:users,id'],
        ]);
        $studentIds = array_map('intval', $validated['student_ids']);

        if (User::query()->where('role', 'student')->whereIn('id', $studentIds)->count() !== count($studentIds)) {
            throw ValidationException::withMessages(['student_ids' => 'تتضمن القائمة حسابًا غير تابع لطالب.']);
        }

        return $studentIds;
    }

    private function assertStudentsDeletable(array $studentIds): void
    {
        $hasUploadedStudyPlans = DB::table('study_plans')->whereIn('uploaded_by', $studentIds)->exists();
        $hasOrganizationMemberships = DB::table('organization_members')->whereIn('user_id', $studentIds)->exists();
        $hasSupportTickets = DB::table('tickets')->whereIn('user_id', $studentIds)->exists();
        $hasSentOrganizationInvitations = DB::table('organization_invitations')->whereIn('invited_by', $studentIds)->exists();

        if ($hasUploadedStudyPlans || $hasOrganizationMemberships || $hasSupportTickets || $hasSentOrganizationInvitations) {
            throw ValidationException::withMessages([
                'student_ids' => 'تعذر الحذف لأن أحد الحسابات مرتبط بتذكرة دعم أو خطة مرفوعة أو عضوية/دعوة لمؤسسة.',
            ]);
        }
    }
}
