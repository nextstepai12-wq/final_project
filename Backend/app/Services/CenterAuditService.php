<?php

namespace App\Services;

use App\Models\CenterAuditLog;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Auth;

class CenterAuditService
{
    /**
     * الهدف: تسجيل عملية تغيير مع هوية المستخدم والمركز.
     * المدخلات: اسم العملية والنموذج والقيم القديمة والجديدة.
     * المخرجات: سجل التدقيق المنشأ.
     * الاستثناءات: LogicException عند غياب المركز.
     */
    public function log(string $action, ?Model $model = null, array $old = [], array $new = []): CenterAuditLog
    {
        $user = Auth::user();
        $centerId = $user?->center_id ?? ($model?->center_id ?? null);

        if ($centerId === null) {
            throw new \LogicException('لا يمكن تسجيل نشاط مركز بدون center_id.');
        }

        $log = CenterAuditLog::create([
            'center_id' => $centerId,
            'user_id' => $user?->id,
            'action' => $action,
            'model_type' => $model ? $model::class : null,
            'model_id' => $model?->getKey(),
            'old_values' => $old,
            'new_values' => $new,
            'ip_address' => request()->ip(),
            'user_agent' => request()->userAgent(),
            'created_at' => now(),
        ]);

        app(CenterMetricsService::class)->forget((int) $centerId);

        return $log;
    }
}
