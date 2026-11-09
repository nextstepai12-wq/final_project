<?php

namespace Tests\Feature\Center;

use App\Models\Center;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;
use Tests\TestCase;

/**
 * اختبار هجرة ملء البيانات المفقودة لأعضاء المراكز التدريبية.
 *
 * الهدف: التأكد من أن كل مستخدم لديه role='center' و center_id
 * يملك سجل عضوية مقابل في جدول organization_members بعد تنفيذ الهجرة.
 */
class BackfillTest extends TestCase
{
    use RefreshDatabase;

    /**
     * تنفيذ منطق الهجرة يدوياً داخل الاختبار.
     *
     * السبب: RefreshDatabase ينفذ كل الهجرات تلقائياً،
     * لكن نحتاج لمحاكاة الحالة قبل الهجرة (مستخدمين بدون عضوية).
     *
     * @param  array  $userIds  معرّفات المستخدمين لملء بياناتهم
     * @return int  عدد السجلات المنشأة
     */
    protected function runBackfillLogic(): int
    {
        $now = now();
        $count = 0;

        $users = DB::table('users')
            ->where('role', 'center')
            ->whereNotNull('center_id')
            ->select('id', 'center_id')
            ->get();

        foreach ($users as $user) {
            $exists = DB::table('organization_members')
                ->where('organization_type', 'center')
                ->where('organization_id', $user->center_id)
                ->where('user_id', $user->id)
                ->exists();

            if (!$exists) {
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

        return $count;
    }

    /**
     * التحقق من أن المستخدمين بدون عضوية يحصلون على سجل عضوية جديد.
     */
    public function test_backfill_creates_membership_for_users_without_one(): void
    {
        $center = Center::factory()->create();

        // إنشاء 3 مستخدمين بـ role='center' و center_id بدون عضوية
        $users = User::factory()->count(3)->create([
            'role'      => 'center',
            'center_id' => $center->id,
        ]);

        // التأكد من عدم وجود سجلات عضوية قبل التنفيذ
        $this->assertEquals(0, DB::table('organization_members')
            ->where('organization_type', 'center')
            ->where('organization_id', $center->id)
            ->count()
        );

        // تنفيذ منطق الملء
        $count = $this->runBackfillLogic();

        // التأكد من إنشاء 3 سجلات
        $this->assertEquals(3, $count);

        // التأكد من أن كل مستخدم لديه سجل عضوية
        foreach ($users as $user) {
            $this->assertDatabaseHas('organization_members', [
                'organization_type' => 'center',
                'organization_id'   => $center->id,
                'user_id'           => $user->id,
                'role'              => 'owner',
            ]);
        }
    }

    /**
     * التحقق من أن المستخدمين الذين لديهم عضوية مسبقة لا يتم تكرار سجلاتهم.
     */
    public function test_backfill_skips_users_with_existing_membership(): void
    {
        $center = Center::factory()->create();

        $user = User::factory()->create([
            'role'      => 'center',
            'center_id' => $center->id,
        ]);

        // إنشاء عضوية مسبقة
        DB::table('organization_members')->insert([
            'organization_type' => 'center',
            'organization_id'   => $center->id,
            'user_id'           => $user->id,
            'role'              => 'member',
            'center_role'       => 'viewer',
            'status'            => 'active',
            'is_active'         => true,
            'created_at'        => now(),
            'updated_at'        => now(),
        ]);

        // تنفيذ منطق الملء
        $count = $this->runBackfillLogic();

        // التأكد من عدم إنشاء سجلات جديدة
        $this->assertEquals(0, $count);

        // التأكد من بقاء السجل الأصلي بدون تغيير
        $this->assertEquals(1, DB::table('organization_members')
            ->where('organization_type', 'center')
            ->where('organization_id', $center->id)
            ->where('user_id', $user->id)
            ->count()
        );

        // التأكد من أن center_role لم يتغير (بقي viewer وليس owner)
        $this->assertDatabaseHas('organization_members', [
            'user_id'     => $user->id,
            'center_role' => 'viewer',
        ]);
    }

    /**
     * التحقق من أن المستخدمين بدون center_id لا يحصلون على عضوية.
     */
    public function test_backfill_ignores_users_without_center_id(): void
    {
        // مستخدم بـ role='center' لكن بدون center_id
        User::factory()->create([
            'role'      => 'center',
            'center_id' => null,
        ]);

        // مستخدم بـ role مختلف
        User::factory()->create([
            'role'      => 'student',
            'center_id' => null,
        ]);

        $count = $this->runBackfillLogic();

        $this->assertEquals(0, $count);
        $this->assertEquals(0, DB::table('organization_members')
            ->where('organization_type', 'center')
            ->count()
        );
    }

    /**
     * التحقق من أن كل مستخدم لديه center_id يملك سجل عضوية (الثابت الرئيسي).
     */
    public function test_every_center_user_has_membership_after_backfill(): void
    {
        $center1 = Center::factory()->create();
        $center2 = Center::factory()->create();

        // مستخدمين في مراكز مختلفة
        User::factory()->count(2)->create([
            'role'      => 'center',
            'center_id' => $center1->id,
        ]);

        User::factory()->count(3)->create([
            'role'      => 'center',
            'center_id' => $center2->id,
        ]);

        // مستخدم ليس مركز (يجب تجاهله)
        User::factory()->create([
            'role'      => 'student',
            'center_id' => null,
        ]);

        // تنفيذ الملء
        $this->runBackfillLogic();

        // الثابت الرئيسي: كل مستخدم بـ center_id يجب أن يملك سجل عضوية
        $centerUsers = DB::table('users')
            ->where('role', 'center')
            ->whereNotNull('center_id')
            ->get();

        foreach ($centerUsers as $user) {
            $hasMembership = DB::table('organization_members')
                ->where('organization_type', 'center')
                ->where('organization_id', $user->center_id)
                ->where('user_id', $user->id)
                ->exists();

            $this->assertTrue(
                $hasMembership,
                "المستخدم #{$user->id} لديه center_id={$user->center_id} لكن بدون سجل عضوية!"
            );
        }

        // التأكد من العدد الصحيح
        $this->assertEquals(5, DB::table('organization_members')
            ->where('organization_type', 'center')
            ->count()
        );
    }

    /**
     * التحقق من أن الحقول المُنشأة لها القيم الصحيحة.
     */
    public function test_backfill_sets_correct_field_values(): void
    {
        $center = Center::factory()->create();

        $user = User::factory()->create([
            'role'      => 'center',
            'center_id' => $center->id,
        ]);

        $this->runBackfillLogic();

        $record = DB::table('organization_members')
            ->where('user_id', $user->id)
            ->where('organization_type', 'center')
            ->first();

        $this->assertNotNull($record);
        $this->assertEquals('center', $record->organization_type);
        $this->assertEquals($center->id, $record->organization_id);
        $this->assertEquals($user->id, $record->user_id);
        $this->assertEquals('owner', $record->role);
        $this->assertEquals('active', $record->status);
        $this->assertNotNull($record->joined_at);
        $this->assertNotNull($record->created_at);
        $this->assertNotNull($record->updated_at);

        // التحقق من الأعمدة الجديدة إذا كانت موجودة
        if (Schema::hasColumn('organization_members', 'center_role')) {
            $this->assertEquals('owner', $record->center_role);
        }
        if (Schema::hasColumn('organization_members', 'is_active')) {
            $this->assertTrue((bool) $record->is_active);
        }
    }
}

/*
ملاحظات الصيانة:
- هذا الاختبار يعيد تنفيذ منطق الهجرة يدوياً بدلاً من الاعتماد على ملف الهجرة مباشرة.
- السبب: RefreshDatabase ينفذ كل الهجرات تلقائياً، فلا يمكن اختبار "قبل وبعد" الهجرة.
- الاختبار الرئيسي (test_every_center_user_has_membership_after_backfill) يتحقق من الثابت العام.
- باقي الاختبارات تغطي الحالات الحدودية (تكرار، مستخدمين بدون center_id، قيم صحيحة).
- يعمل على SQLite (اختبارات) و PostgreSQL (إنتاج) بنفس الطريقة.
*/
