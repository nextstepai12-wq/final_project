<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

/**
 * هجرة ملء البيانات المفقودة لأعضاء المراكز التدريبية.
 *
 * الهدف: ضمان أن كل مستخدم لديه role='center' و center_id موجود
 * يملك سجل عضوية مقابل في جدول organization_members.
 *
 * الحالة: بعض المستخدمين القدامى لديهم center_id لكن بدون سجل عضوية،
 * مما يسبب خطأ 403 عند تطبيق نظام الصلاحيات الجديد.
 */
return new class extends Migration
{
    /**
     * تنفيذ الهجرة — إنشاء سجلات عضوية للمستخدمين المفقودين.
     *
     * الآلية:
     * 1. التحقق من وجود الجداول المطلوبة
     * 2. جلب المستخدمين بـ role='center' و center_id ليس فارغاً
     * 3. تصفية من ليس لديهم سجل عضوية من نوع 'center'
     * 4. إنشاء سجلات جديدة بدور 'owner' (لأنهم المسؤولون الحاليون)
     *
     * @return void
     */
    public function up(): void
    {
        // التحقق من وجود الجداول المطلوبة
        if (!Schema::hasTable('users') || !Schema::hasTable('organization_members')) {
            echo "تخطي: أحد الجداول المطلوبة غير موجود.\n";
            return;
        }

        $now = now();
        $count = 0;

        // جلب كل المستخدمين الذين لديهم role='center' و center_id ليس فارغاً
        $users = DB::table('users')
            ->where('role', 'center')
            ->whereNotNull('center_id')
            ->select('id', 'center_id')
            ->get();

        foreach ($users as $user) {
            // التحقق من عدم وجود سجل عضوية مسبق لهذا المستخدم في هذا المركز
            $exists = DB::table('organization_members')
                ->where('organization_type', 'center')
                ->where('organization_id', $user->center_id)
                ->where('user_id', $user->id)
                ->exists();

            if (!$exists) {
                // بناء بيانات السجل الأساسية
                $record = [
                    'organization_type' => 'center',
                    'organization_id'   => $user->center_id,
                    'user_id'           => $user->id,
                    'role'              => 'owner',
                    'status'            => 'active',
                    'joined_at'         => $now,
                    'created_at'        => $now,
                    'updated_at'        => $now,
                ];

                // إضافة الأعمدة الجديدة فقط إذا كانت موجودة
                // (في حال تنفيذ هذه الهجرة بعد 000001)
                if (Schema::hasColumn('organization_members', 'center_role')) {
                    $record['center_role'] = 'owner';
                }
                if (Schema::hasColumn('organization_members', 'is_active')) {
                    $record['is_active'] = true;
                }

                DB::table('organization_members')->insert($record);
                $count++;
            }
        }

        echo "تم إنشاء {$count} سجل عضوية جديد للمراكز التدريبية.\n";
    }

    /**
     * التراجع عن الهجرة — لا يتم حذف أي شيء.
     *
     * السبب: البيانات المُنشأة هي بيانات حقيقية لمستخدمين فعليين،
     * وحذفها سيؤدي لفقدان صلاحياتهم ومنعهم من الوصول.
     *
     * @return void
     */
    public function down(): void
    {
        // لا نحذف أي سجل — هذه بيانات حقيقية لمستخدمين فعليين
        // حذفها سيؤدي لخطأ 403 عند محاولة الوصول للمركز
        echo "لا يمكن التراجع عن هذه الهجرة — البيانات حقيقية.\n";
    }
};

/*
ملاحظات الصيانة:
- هذه الهجرة تُنفذ مرة واحدة فقط لملء البيانات المفقودة.
- تعتمد على هجرة 2026_10_20_000001 التي تضيف أعمدة center_role و permissions و is_active.
- لا تعدل أي سجل موجود ولا تحذف أي شيء.
- تفترض أن المستخدمين الحاليين بـ role='center' هم مدراء مراكز (center_role='owner').
- في حال وجود center_role أو is_active كأعمدة غير موجودة بعد، ستفشل الهجرة — يجب تنفيذ 000001 أولاً.
- down() فارغة عمداً لحماية البيانات الحقيقية.
*/
