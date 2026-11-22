<?php

namespace App\Http\Controllers\Center;

use Illuminate\Support\Facades\DB;
use Illuminate\Http\RedirectResponse;
use App\Http\Requests\Center\ApproveCertificateRequest;
use App\Services\CenterAuditService;
use Symfony\Component\HttpFoundation\Response;
use App\Models\CenterCertificate;
use App\Services\CenterMetricsService;
use Illuminate\Foundation\Auth\Access\AuthorizesRequests;

class CertificatesController extends CenterController
{
    use AuthorizesRequests;
    public function __invoke(): Response
    {
        $center = $this->center();
        $certificates = DB::table('center_certificates as certificates')
            ->join('center_enrollments as enrollments', 'enrollments.id', '=', 'certificates.center_enrollment_id')
            ->join('center_courses as courses', 'courses.id', '=', 'enrollments.center_course_id')
            ->leftJoin('center_students as students', 'students.id', '=', 'enrollments.center_student_id')
            ->where('courses.center_id', $center->id)
            ->select('certificates.*', 'courses.title as course_title', 'students.name as student_name', 'students.email as student_email')
            ->orderByDesc('certificates.created_at')
            ->paginate(25)->withQueryString();
        $certificateCount = $certificates->total();
        $pendingCertificateCount = DB::table('center_certificates as certificates')
            ->join('center_enrollments as enrollments', 'enrollments.id', '=', 'certificates.center_enrollment_id')
            ->join('center_courses as courses', 'courses.id', '=', 'enrollments.center_course_id')
            ->where('courses.center_id', $center->id)
            ->whereIn('certificates.status', ['pending', 'under_review'])->count();
        // نستدعي خدمة الإحصاءات الموحدة بدل تكرار استعلامات السايدبار.
        $metrics = app(CenterMetricsService::class)->sidebarCounts($center->id);
        $sidebarCourseCount = $metrics['courses'];
        $sidebarStudentCount = $metrics['students'];

        return response()->view('center.certificates', compact(
            'center',
            'certificates',
            'certificateCount',
            'pendingCertificateCount',
            'sidebarCourseCount',
            'sidebarStudentCount'
        ));
    }

    public function approve(ApproveCertificateRequest $request, int $certificateId): RedirectResponse
    {
        $center = $this->center();
        $certificate = CenterCertificate::query()->with('enrollment.course')->findOrFail($certificateId);
        // اعتماد الشهادة عملية حساسة ولا يسمح بها إلا Policy المدير المرتبط بالمركز.
        $this->authorize('update', $certificate);
        DB::transaction(function () use ($certificateId): void {
            DB::table('center_certificates')->where('id', $certificateId)->update([
                'status' => 'approved', 'issued_at' => now(), 'updated_at' => now(),
            ]);
            app(CenterAuditService::class)->log('certificate.approved', null, [], ['certificate_id' => $certificateId]);
        });
        return back()->with('status', 'تم اعتماد الشهادة.');
    }



    /** إصدار شهادة جديدة لطالب مسجل في دورة */
    public function issue(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'center_enrollment_id' => ['required', 'exists:center_enrollments,id'],
            'final_grade'          => ['nullable', 'numeric', 'min:0', 'max:100'],
        ]);

        $enrollment = DB::table('center_enrollments')->where('id', $data['center_enrollment_id'])->first();

        // توليد رقم شهادة مميز
        $certNumber = 'CERT-' . date('Y') . '-' . strtoupper(bin2hex(random_bytes(3)));

        DB::table('center_certificates')->updateOrInsert(
            ['center_enrollment_id' => $enrollment->id],
            [
                'certificate_number' => $certNumber,
                'status'             => 'approved',
                'issued_at'          => now(),
                'updated_at'         => now(),
                'created_at'         => now(),
            ]
        );

        // تحديث حالة التسجيل لمكتمل
        DB::table('center_enrollments')->where('id', $enrollment->id)->update([
            'status'       => 'completed',
            'completed_at' => now(),
            'final_grade'  => $data['final_grade'] ?? $enrollment->final_grade,
        ]);

        // إرسال إشعار فوري للطالب بأن شهادته صدرت
        $student = DB::table('center_students')->where('id', $enrollment->center_student_id)->first();
        if ($student && $student->user_id) {
            \App\Models\UserNotification::notify(
                $student->user_id,
                'center',
                'مبروك! تم إصدار شهادتك التدريبية 🎓',
                'أصدر لك المركز شهادة إتمام الدورة بنجاح. يمكنك استعراضها الآن من نشاطك التدريبي.',
                url('/student/training')
            );
        }

        return back()->with('status', 'تم إصدار الشهادة بنجاح وإشعار الطالب.');
    }




}
