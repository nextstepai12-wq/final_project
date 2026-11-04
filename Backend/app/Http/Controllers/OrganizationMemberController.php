<?php

namespace App\Http\Controllers;

use App\Http\Requests\InviteOrganizationMemberRequest;
use App\Models\OrganizationInvitation;
use App\Models\OrganizationMember;
use App\Models\User;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;
use App\Mail\OrganizationInvitationMail;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use OpenApi\Attributes as OA;
class OrganizationMemberController extends Controller
{


    #[OA\Get(
        path: '/api/university/members',
        operationId: 'getUniversityMembers',
        tags: ['University - Members'],
        summary: 'جلب قائمة أعضاء فريق الجامعة',
        security: [['sanctum' => []]],
        responses: [
            new OA\Response(
                response: 200,
                description: 'تم جلب الأعضاء بنجاح'
            ),
            new OA\Response(
                response: 401,
                description: 'المستخدم غير مسجل الدخول'
            ),
            new OA\Response(
                response: 403,
                description: 'لا توجد صلاحية لعرض أعضاء الفريق'
            ),
        ]
    )]


    public function index(Request $request): JsonResponse
    {
        $user = $request->user();

        if (!$user) {
            return response()->json([
                'message' => 'Unauthenticated.',
            ], 401);
        }

        if (!$user->university_id) {
            return response()->json([
                'message' => 'لا يوجد جامعة مرتبطة بهذا الحساب.',
            ], 403);
        }

        $universityId = $user->university_id;

        // لازم يكون اليوزر الحالي عضو فعّال بنفس الجامعة
        $isMember = OrganizationMember::query()
            ->where('organization_type', 'university')
            ->where('organization_id', $universityId)
            ->where('user_id', $user->id)
            ->where('status', 'active')
            ->exists();

        if (!$isMember) {
            return response()->json([
                'message' => 'ليس لديك صلاحية لعرض أعضاء الفريق.',
            ], 403);
        }

        // المستخدمين اللي لسا دعوتهم معلّقة (ما قبلوها)
        $pendingUserIds = OrganizationInvitation::query()
            ->where('organization_type', 'university')
            ->where('organization_id', $universityId)
            ->where('status', 'pending')
            ->pluck('user_id')
            ->all();

        $members = OrganizationMember::query()
            ->join('users', 'users.id', '=', 'organization_members.user_id')
            ->where('organization_members.organization_type', 'university')
            ->where('organization_members.organization_id', $universityId)
            ->orderBy('organization_members.id')
            ->get([
                'organization_members.id as id',
                'organization_members.user_id as user_id',
                'organization_members.role as role',
                'organization_members.status as status',
                'users.name as name',
                'users.email as email',
            ])
            ->map(function ($m) use ($pendingUserIds) {
                // بالداتابيس العضو المدعو حالته inactive لحد ما يقبل الدعوة،
                // بس بالواجهة لازم يظهر "معلّق" مش "موقوف"
                $status = $m->status;

                if ($status !== 'active' && in_array($m->user_id, $pendingUserIds)) {
                    $status = 'pending';
                }

                return [
                    'id' => $m->id,
                    'user_id' => $m->user_id,
                    'name' => $m->name,
                    'email' => $m->email,
                    'role' => $m->role,
                    'status' => $status,
                ];
            })
            ->values();

        return response()->json([
            'success' => true,
            'data' => [
                'members' => $members,
            ],
        ]);
    }

    public function invite(InviteOrganizationMemberRequest $request): JsonResponse
    {
        $user = $request->user();

        if (!$user) {
            return response()->json([
                'message' => 'Unauthenticated.',
            ], 401);
        }

        if (!$user->university_id) {
            return response()->json([
                'message' => 'لا يوجد جامعة مرتبطة بهذا الحساب.',
            ], 403);
        }

        // التأكد أن الشخص الحالي Admin للجامعة
        $isAdmin = OrganizationMember::query()
            ->where('organization_type', 'university')
            ->where('organization_id', $user->university_id)
            ->where('user_id', $user->id)
            ->where('role', 'admin')
            ->where('status', 'active')
            ->exists();

        if (!$isAdmin) {
            return response()->json([
                'message' => 'ليس لديك صلاحية لإضافة أعضاء.',
            ], 403);
        }

        // منع إنشاء User بنفس البريد
        if (User::where('email', $request->email)->exists()) {
            return response()->json([
                'message' => 'هذا البريد الإلكتروني لديه حساب بالفعل.',
            ], 422);
        }

        // منع وجود دعوة معلقة لنفس البريد
        $existingInvitation = OrganizationInvitation::query()
            ->where('organization_type', 'university')
            ->where('organization_id', $user->university_id)
            ->where('email', $request->email)
            ->where('status', 'pending')
            ->where('expires_at', '>', now())
            ->exists();

        if ($existingInvitation) {
            return response()->json([
                'message' => 'يوجد دعوة معلقة لهذا البريد الإلكتروني بالفعل.',
            ], 422);
        }

        $rawToken = Str::random(64);

        DB::beginTransaction();

        try {
            // 1. إنشاء User
            $newUser = User::create([
                'name' => $request->name,
                'email' => $request->email,
                'password' => null,
                'role' => 'university',
                'university_id' => $user->university_id,
                'must_change_password' => true,
            ]);

            // 2. إنشاء Organization Member
            $member = OrganizationMember::create([
                'organization_type' => 'university',
                'organization_id' => $user->university_id,
                'user_id' => $newUser->id,
                'role' => $request->role,
                'status' => 'inactive',
                'invited_at' => now(),
            ]);

            // 3. إنشاء Invitation
            $invitation = OrganizationInvitation::create([
                'organization_type' => 'university',
                'organization_id' => $user->university_id,
                'user_id' => $newUser->id,
                'name' => $request->name,
                'email' => $request->email,
                'role' => $request->role,
                'token_hash' => Hash::make($rawToken),
                'invited_by' => $user->id,
                'expires_at' => now()->addHours(24),
                'status' => 'pending',
            ]);

            DB::commit();

        } catch (\Throwable $e) {

            DB::rollBack();

            Log::error('Failed to create organization invitation', [
                'error' => $e->getMessage(),
            ]);

            return response()->json([
                'success' => false,
                'message' => 'حدث خطأ أثناء إنشاء الدعوة.',
            ], 500);
        }

        // 4. إرسال الدعوة عبر Email - خارج الـ transaction تمامًا
        // فشل الإرسال هنا لا يجب أن يؤثر على البيانات اللي اتحفظت بالفعل
        try {
            Mail::to($invitation->email)
                ->send(new OrganizationInvitationMail($invitation, $rawToken));

            $emailSent = true;

        } catch (\Throwable $e) {

            Log::error('Failed to send organization invitation email', [
                'invitation_id' => $invitation->id,
                'error' => $e->getMessage(),
            ]);

            $emailSent = false;
        }

        return response()->json([
            'success' => true,
            'message' => $emailSent
                ? 'تم إنشاء العضو وإرسال الدعوة بنجاح.'
                : 'تم إنشاء العضو، لكن فشل إرسال بريد الدعوة. يمكنك إعادة الإرسال لاحقًا.',
            'data' => [
                'user_id' => $newUser->id,
                'member_id' => $member->id,
                'invitation_id' => $invitation->id,
                'name' => $newUser->name,
                'email' => $newUser->email,
                'role' => $member->role,
                // للواجهة: المدعو لسا ما قبل = "معلّق"
                'status' => 'pending',
                'expires_at' => $invitation->expires_at,
                'email_sent' => $emailSent,
            ],
        ], 201);
    }


    public function verifyCredentials(Request $request): JsonResponse
    {
        $currentUser = $request->user();

        if (!$currentUser) {
            return response()->json([
                'valid' => false,
                'message' => 'انتهت جلسة تسجيل الدخول، يرجى تسجيل الدخول مرة أخرى.',
            ], 401);
        }

        $request->validate([
            'username' => ['required', 'string'],
            'password' => ['required', 'string'],
        ]);

        // نتأكد أن اسم المستخدم المدخل هو حساب المستخدم الحالي
        $usernameMatches = strtolower(trim($request->username))
            === strtolower(trim($currentUser->email));

        if (!$usernameMatches) {
            return response()->json([
                'valid' => false,
                'message' => 'بيانات المستخدم لا تطابق الحساب المسجل حاليًا.',
            ], 401);
        }

        // التحقق من كلمة المرور
        if (!Hash::check($request->password, $currentUser->password)) {
            return response()->json([
                'valid' => false,
                'message' => 'كلمة المرور غير صحيحة.',
            ], 401);
        }

        return response()->json([
            'valid' => true,
            'message' => 'تم التحقق من الهوية بنجاح.',
        ]);
    }


        /**
     * تعديل دور عضو في فريق الجامعة.
     * PUT /api/university/members/{id}/role
     */

    public function updateRole(Request $request, int $id): JsonResponse
    {
        $user = $request->user();

        if (!$user || !$user->hasPermission('manage-team')) {
            return response()->json([
                'success' => false,
                'message' => 'ليس لديك صلاحية لتعديل أدوار أعضاء الفريق.',
            ], 403);
        }

        $validated = $request->validate([
            'role' => ['required', 'string', 'in:admin,editor'],
        ]);

        $universityId = $user->university_id;

        // البحث عن العضو ضمن الجامعة الحالية فقط.
        $member = OrganizationMember::query()
            ->where('id', $id)
            ->where('organization_type', 'university')
            ->where('organization_id', $universityId)
            ->first();

        if (!$member) {
            return response()->json([
                'success' => false,
                'message' => 'العضو غير موجود ضمن فريق جامعتك.',
            ], 404);
        }

        $newRole = $validated['role'];

        // منع تخفيض آخر مدير فعّال في الجامعة.
        if (
            $member->status === 'active' &&
            $member->role === 'admin' &&
            $newRole !== 'admin'
        ) {
            $activeAdmins = OrganizationMember::query()
                ->where('organization_type', 'university')
                ->where('organization_id', $universityId)
                ->where('role', 'admin')
                ->where('status', 'active')
                ->count();

            if ($activeAdmins <= 1) {
                return response()->json([
                    'success' => false,
                    'message' => 'لا يمكن تخفيض دور آخر مدير فعّال في الجامعة.',
                ], 422);
            }
        }

        DB::transaction(function () use ($member, $newRole, $universityId) {

            $member->update([
                'role' => $newRole,
            ]);

            // إذا كانت دعوة العضو ما زالت معلّقة، نحدّث دورها أيضًا.
            OrganizationInvitation::query()
                ->where('organization_type', 'university')
                ->where('organization_id', $universityId)
                ->where('user_id', $member->user_id)
                ->where('status', 'pending')
                ->update([
                    'role' => $newRole,
                ]);
        });

        $member->refresh();

        return response()->json([
            'success' => true,
            'message' => 'تم تعديل دور العضو بنجاح.',
            'data' => [
                'id' => $member->id,
                'user_id' => $member->user_id,
                'role' => $member->role,
                'status' => $member->status,
            ],
        ]);
    }


    /**
     * إزالة عضو من فريق الجامعة.
     * DELETE /api/university/members/{id}
     */
  
    public function destroy(Request $request, int $id): JsonResponse
    {
        $user = $request->user();

        if (!$user || !$user->hasPermission('manage-team')) {
            return response()->json([
                'success' => false,
                'message' => 'ليس لديك صلاحية لإزالة أعضاء الفريق.',
            ], 403);
        }

        $universityId = $user->university_id;

        // التأكد أن العضو يتبع الجامعة الحالية.
        $member = OrganizationMember::query()
            ->where('id', $id)
            ->where('organization_type', 'university')
            ->where('organization_id', $universityId)
            ->first();

        if (!$member) {
            return response()->json([
                'success' => false,
                'message' => 'العضو غير موجود ضمن فريق جامعتك.',
            ], 404);
        }

        // منع إزالة آخر مدير فعّال.
        if ($member->status === 'active' && $member->role === 'admin') {

            $activeAdmins = OrganizationMember::query()
                ->where('organization_type', 'university')
                ->where('organization_id', $universityId)
                ->where('role', 'admin')
                ->where('status', 'active')
                ->count();

            if ($activeAdmins <= 1) {
                return response()->json([
                    'success' => false,
                    'message' => 'لا يمكن إزالة آخر مدير فعّال في الجامعة.',
                ], 422);
            }
        }

        DB::transaction(function () use ($member, $universityId) {

            // إلغاء الدعوات المعلّقة المرتبطة بهذا العضو.
            OrganizationInvitation::query()
                ->where('organization_type', 'university')
                ->where('organization_id', $universityId)
                ->where('user_id', $member->user_id)
                ->where('status', 'pending')
                ->delete();

            // حذف العضوية فقط، وليس حساب المستخدم.
            $member->delete();
        });

        return response()->json([
            'success' => true,
            'message' => 'تمت إزالة العضو من فريق الجامعة بنجاح.',
            'data' => [
                'member_id' => $id,
                'user_id' => $member->user_id,
            ],
        ]);
    }


}
