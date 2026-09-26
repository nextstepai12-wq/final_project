<?php

namespace App\Http\Controllers;

use App\Mail\InvitationVerificationCodeMail;
use App\Models\InvitationVerificationCode;
use App\Models\OrganizationInvitation;
use App\Models\OrganizationMember;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Str;
use App\Models\Notification;
class OrganizationInvitationController extends Controller
{
    public function show(string $token)
    {
        $invitation = $this->resolveInvitation($token);

        return view('organization.invitation-show', [
            'invitation' => $invitation,
            'token' => $token,
        ]);
    }

    public function accept(string $token)
    {
        $invitation = $this->resolveInvitation($token);

        // إذا مسجّل دخول بنفس بريد الدعوة، أضِفه مباشرة بدون كود/كلمة مرور
        if (Auth::check() && Auth::user()->email === $invitation->email) {
            $this->attachMember(Auth::user(), $invitation);

          return redirect()->route('university.dashboard')
    ->with('success', 'تم قبولك بنجاح في المنظمة.');
        }

        return redirect()->route('organization.invitation.waiting', $token);
    }

    public function waiting(string $token)
    {
        $invitation = $this->resolveInvitation($token);

        return view('organization.invitation-waiting', [
            'invitation' => $invitation,
            'token' => $token,
        ]);
    }

    public function sendCode(string $token)
    {
        $invitation = $this->resolveInvitation($token);

        $code = (string) random_int(100000, 999999);

        InvitationVerificationCode::where('organization_invitation_id', $invitation->id)->delete();

        InvitationVerificationCode::create([
            'organization_invitation_id' => $invitation->id,
            'email' => $invitation->email,
            'code' => Hash::make($code),
            'code_expires_at' => now()->addMinutes(10),
        ]);

        Mail::to($invitation->email)->send(new InvitationVerificationCodeMail($code));

        return redirect()
            ->route('organization.invitation.code.show', $token)
            ->with('status', 'تم إرسال كود التحقق إلى بريدك الإلكتروني.');
    }

    public function showVerifyCode(string $token)
    {
        $invitation = $this->resolveInvitation($token);

        return view('organization.invitation-verify-code', [
            'invitation' => $invitation,
            'token' => $token,
        ]);
    }

    public function verifyCode(Request $request, string $token)
    {
        $invitation = $this->resolveInvitation($token);

        $request->validate([
            'code' => 'required|string',
        ], [
            'code.required' => 'يرجى إدخال الكود.',
        ]);

        $record = InvitationVerificationCode::where('organization_invitation_id', $invitation->id)
            ->whereNull('verified_at')
            ->latest()
            ->first();

        if (!$record) {
            return back()->with('error', 'لا يوجد كود صالح، يرجى طلب كود جديد.');
        }

        if (now()->greaterThan($record->code_expires_at)) {
            return back()->with('error', 'انتهت صلاحية الكود، يرجى طلب كود جديد.');
        }

        if (!Hash::check($request->code, $record->code)) {
            return back()->with('error', 'الكود غير صحيح.');
        }

        $verifyToken = Str::random(60);

        $record->update([
            'verify_token' => $verifyToken,
            'verify_token_expires_at' => now()->addMinutes(15),
            'verified_at' => now(),
        ]);

        session(["invitation_verify_token.$token" => $verifyToken]);

        return redirect()->route('organization.invitation.password.show', $token);
    }

    public function showSetPassword(string $token)
    {
        $invitation = $this->resolveInvitation($token);
        $this->authorizeVerified($token, $invitation);

        return view('organization.invitation-set-password', [
            'invitation' => $invitation,
            'token' => $token,
        ]);
    }

    public function setPassword(Request $request, string $token)
    {
        $invitation = $this->resolveInvitation($token);
        $this->authorizeVerified($token, $invitation);

        $request->validate([
            'name' => $invitation->name ? 'nullable' : 'required|string|max:255',
            'password' => 'required|string|min:8|confirmed',
        ], [
            'name.required' => 'يرجى إدخال الاسم.',
            'password.min' => 'كلمة المرور يجب أن تكون 8 أحرف على الأقل.',
            'password.confirmed' => 'تأكيد كلمة المرور غير متطابق.',
        ]);

        DB::beginTransaction();

        try {
            // العضو الجديد اتعمل له User فعلاً وقت إرسال الدعوة (بدون باسورد).
            // هنا لازم نجيب نفس اليوزر ده ونعدّل عليه، مش ننشئ واحد جديد بنفس الإيميل.
            $user = User::find($invitation->user_id);

            if (!$user) {
                DB::rollBack();
                return back()->with('error', 'حساب المستخدم المرتبط بهذه الدعوة غير موجود.');
            }

            $user->update([
                'name' => $invitation->name ?: $request->name,
                'password' => Hash::make($request->password),
                'email_verified_at' => now(),
                'must_change_password' => false,
            ]);

            $this->attachMember($user, $invitation);

            InvitationVerificationCode::where('organization_invitation_id', $invitation->id)->delete();

            DB::commit();
        } catch (\Throwable $e) {
            DB::rollBack();
            return back()->with('error', 'حدث خطأ أثناء إنشاء الحساب.');
        }

        session()->forget("invitation_verify_token.$token");

        Auth::login($user);

        return redirect()->route('university.dashboard')
    ->with('success', 'تم إنشاء حسابك وقبولك في المنظمة بنجاح.');
    }

    private function resolveInvitation(string $token): OrganizationInvitation
    {
        $invitations = OrganizationInvitation::where('status', 'pending')->get();

        $invitation = null;
        foreach ($invitations as $candidate) {
            if (Hash::check($token, $candidate->token_hash)) {
                $invitation = $candidate;
                break;
            }
        }

        if (!$invitation) {
            abort(404, 'رابط الدعوة غير صالح.');
        }

        if ($invitation->expires_at && $invitation->expires_at->isPast()) {
            abort(410, 'انتهت صلاحية رابط الدعوة.');
        }

        return $invitation;
    }

    private function authorizeVerified(string $token, OrganizationInvitation $invitation): void
    {
        $verifyToken = session("invitation_verify_token.$token");

        if (!$verifyToken) {
            abort(403, 'يرجى التحقق من الكود أولاً.');
        }

        $record = InvitationVerificationCode::where('organization_invitation_id', $invitation->id)
            ->where('verify_token', $verifyToken)
            ->whereNotNull('verified_at')
            ->first();

        if (!$record || now()->greaterThan($record->verify_token_expires_at)) {
            abort(403, 'انتهت صلاحية التحقق، يرجى إعادة المحاولة.');
        }
    }

    private function attachMember(User $user, OrganizationInvitation $invitation): void
    {
        OrganizationMember::updateOrCreate(
            [
                'organization_type' => $invitation->organization_type,
                'organization_id' => $invitation->organization_id,
                'user_id' => $user->id,
            ],
            [
                'role' => $invitation->role,
                'status' => 'active',
            ]
        );

        $invitation->update([
            'status' => 'accepted',
            'accepted_at' => now(),
            'user_id' => $user->id,
        ]);

        $roleName = $invitation->role === 'admin' ? 'مدير الجامعة' : 'محرر المحتوى';

        Notification::create([
            'university_id' => $invitation->organization_id, // معرّف الجامعة/المنظمة
            'title'         => 'انضمام عضو جديد للفريق 👥',
            'description'   => 'أتم ' . ($user->name ?? $invitation->name ?? 'عضو جديد') . ' انضمامه إلى المنظمة بصفة (' . $roleName . ').',
            'category'      => 'team', // تصنيف الفريق
        ]);
    }

}
