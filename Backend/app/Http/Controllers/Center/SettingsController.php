<?php

namespace App\Http\Controllers\Center;

use Illuminate\Support\Facades\DB;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use App\Http\Requests\Center\UpdateCenterSettingsRequest;
use Symfony\Component\HttpFoundation\Response;
use Illuminate\Foundation\Auth\Access\AuthorizesRequests;

class SettingsController extends CenterController
{
    use AuthorizesRequests;

    /**
     * عرض إعدادات المركز الحالية مع أعضاء الفريق.
     *
     * @return Response
     */
    public function __invoke(): Response
    {
        $center = $this->center();
        $teamMembers = DB::table('users')
            ->where('center_id', $center->id)
            ->select('id', 'name', 'email', 'role', 'created_at', 'last_active_at')
            ->orderBy('created_at')
            ->get();
        $teamMemberCount = $teamMembers->count();

        return response()->view('center.settings', compact(
            'center',
            'teamMembers',
            'teamMemberCount'
        ));
    }

    /**
     * تفعيل المصادقة الثنائية لمركز المستخدم الحالي.
     *
     * @param  Request  $request
     * @return RedirectResponse
     */
    public function enable2FA(Request $request): RedirectResponse
    {
        $center = $this->center();

        // يتم حفظ سجل مؤقت للمصادقة الثنائية داخل جدول متوافق مع النسق الحالي.
        DB::table('two_factor_secrets')->insert([
            'center_id' => $center->id,
            'user_id' => auth()->id(),
            'secret' => Str::random(32),
            'enabled_at' => now(),
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        return back()->with('status', 'تم التفعيل.');
    }

    /**
     * إنشاء مفتاح API جديد لمركز المستخدم الحالي وعرضه مرة واحدة.
     *
     * @param  Request  $request
     * @return RedirectResponse
     */
    public function storeApiKey(Request $request): RedirectResponse
    {
        $center = $this->center();
        $validated = $request->validate([
            'name' => ['required'],
        ]);

        $apiKey = Str::random(64);

        // نقوم بتسجيل مفتاح HASH فقط، مع عرض المفتاح الفعلي مرة واحدة فقط.
        DB::table('center_api_keys')->insert([
            'center_id' => $center->id,
            'name' => $validated['name'],
            'key_hash' => hash('sha256', $apiKey),
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        return back()->with('status', 'تم إنشاء المفتاح.')->with('api_key', $apiKey);
    }

    public function update(UpdateCenterSettingsRequest $request): RedirectResponse
    {
        $center = $this->center();
        // إعدادات المركز تعديل محمي ولا يمر إلا عبر سياسة المركز.
        $this->authorize('update', $center);
        $center->update($request->validated());

        return redirect()
            ->route('center.settings')
            ->with('status', 'تم حفظ بيانات المركز بنجاح.');
    }
}

/*
ملاحظات الصيانة:
- تمت إضافة إجراءات 2FA ومفتاح API كخيارات قابلة للتحديث دون تعديل الواجهة.
- جميع عمليات القيد مرتبطة بالـ center الحالي فقط.
- تم الاحتفاظ بالـ update الحالي مع سياسة الوصول المعمول بها.
*/
