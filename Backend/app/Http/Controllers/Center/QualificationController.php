<?php

namespace App\Http\Controllers\Center;

use Illuminate\Support\Facades\DB;
use Illuminate\Http\RedirectResponse;
use App\Http\Requests\Center\StoreQualificationRequest;
use App\Services\CenterAuditService;
use Symfony\Component\HttpFoundation\Response;
use App\Models\CenterQualification;
use Illuminate\Foundation\Auth\Access\AuthorizesRequests;

class QualificationController extends CenterController
{
    use AuthorizesRequests;
    public function __invoke(): Response
    {
        $center = $this->center();
        $qualifications = DB::table('center_qualifications')
            ->where('center_id', $center->id)
            ->orderByDesc('created_at')
            ->paginate(25)->withQueryString();
        $qualificationCount = $qualifications->total();
        $approvedQualificationCount = DB::table('center_qualifications')
            ->where('center_id', $center->id)->where('status', 'approved')->count();
        $latestQualification = $qualifications->getCollection()->first();

        return response()->view('center.qualification', compact(
            'center',
            'qualifications',
            'qualificationCount',
            'approvedQualificationCount',
            'latestQualification'
        ));
    }

    public function store(StoreQualificationRequest $request): RedirectResponse
    {
        $center = $this->center();
        $qualification = new CenterQualification(['center_id' => $center->id]);
        // نتحقق من صلاحية إنشاء مؤهل قبل إدخال أي بيانات جديدة.
        $this->authorize('create', $qualification);
        $qualificationId = DB::table('center_qualifications')->insertGetId([
            'center_id' => $center->id,
            'type' => $request->validated('type'),
            'title' => $request->validated('title'),
            'file_path' => $request->validated('file_path'),
            'status' => 'pending',
            'created_at' => now(),
            'updated_at' => now(),
        ]);
        app(CenterAuditService::class)->log('qualification.created', null, [], ['qualification_id' => $qualificationId]);
        return back()->with('status', 'تم إرسال المؤهل للمراجعة.');
    }
}
