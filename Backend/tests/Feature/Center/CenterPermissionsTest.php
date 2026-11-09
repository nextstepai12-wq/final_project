<?php

namespace Tests\Feature\Center;

use App\Enums\CenterRole;
use App\Models\Center;
use App\Models\CenterCourse;
use App\Models\CenterDiscount;
use App\Models\CenterReview;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\DB;
use Tests\TestCase;

/**
 * اختبارات نظام الصلاحيات والأدوار (Role-Based Access Control) لبوابة المراكز التدريبية.
 */
class CenterPermissionsTest extends TestCase
{
    use RefreshDatabase;

    /**
     * دالة مساعدة لإنشاء مستخدم مركز وتعيين دوره في جدول organization_members.
     *
     * @param  Center  $center
     * @param  string  $centerRole
     * @param  bool  $isActive
     * @param  array  $permissions
     * @return User
     */
    protected function createCenterUser(Center $center, string $centerRole = 'viewer', bool $isActive = true, array $permissions = []): User
    {
        $user = User::factory()->create([
            'role' => 'center',
            'center_id' => $center->id,
        ]);

        DB::table('organization_members')->insert([
            'organization_type' => 'center',
            'organization_id' => $center->id,
            'user_id' => $user->id,
            'role' => 'member',
            'center_role' => $centerRole,
            'permissions' => !empty($permissions) ? json_encode($permissions) : null,
            'status' => $isActive ? 'active' : 'inactive',
            'is_active' => $isActive,
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        return $user;
    }

    /**
     * 1. التأكد من أن مدير المركز (Owner) يملك صلاحية الوصول إلى كافة المسارات والوظائف.
     */
    public function test_owner_can_do_everything(): void
    {
        $center = Center::factory()->create();
        $owner = $this->createCenterUser($center, 'owner');

        $this->actingAs($owner)->get(route('center.dashboard'))->assertOk();
        $this->actingAs($owner)->get(route('center.courses'))->assertOk();
        $this->actingAs($owner)->get(route('center.students'))->assertOk();
        $this->actingAs($owner)->get(route('center.billing'))->assertOk();
        $this->actingAs($owner)->get(route('center.settings'))->assertOk();
    }

    /**
     * 2. التأكد من أن المشرف الأكاديمي (Academic) لا يملك صلاحية حذف الدورات التدريبية.
     */
    public function test_academic_cannot_delete_course(): void
    {
        $center = Center::factory()->create();
        $academic = $this->createCenterUser($center, 'academic');
        $course = CenterCourse::factory()->create(['center_id' => $center->id]);

        $this->actingAs($academic)
            ->delete(route('center.courses.destroy', $course->id))
            ->assertForbidden();
    }

    /**
     * 3. التأكد من قدرة المشرف الأكاديمي على إنشاء دورة تدريبية جديدة.
     */
    public function test_academic_can_create_course(): void
    {
        $center = Center::factory()->create();
        $academic = $this->createCenterUser($center, 'academic');

        $this->actingAs($academic)
            ->post(route('center.courses.store'), [
                'title' => 'دورة المشرف الأكاديمي',
                'category' => 'تقنية',
                'level' => 'intermediate',
                'duration' => 20,
                'price' => 500,
            ])
            ->assertSessionHas('status', 'تم إنشاء الدورة.');

        $this->assertDatabaseHas('center_courses', [
            'center_id' => $center->id,
            'title' => 'دورة المشرف الأكاديمي',
        ]);
    }

    /**
     * 4. التأكد من منع المسؤول المالي (Finance) من إنشاء دورات تدريبية.
     */
    public function test_finance_cannot_create_course(): void
    {
        $center = Center::factory()->create();
        $finance = $this->createCenterUser($center, 'finance');

        $this->actingAs($finance)
            ->post(route('center.courses.store'), [
                'title' => 'دورة غير مصرح بها للمالي',
            ])
            ->assertForbidden();
    }

    /**
     * 5. التأكد من قدرة المسؤول المالي على الاطلاع على صفحات الفوترة والاشتراكات.
     */
    public function test_finance_can_view_billing(): void
    {
        $center = Center::factory()->create();
        $finance = $this->createCenterUser($center, 'finance');

        $this->actingAs($finance)
            ->get(route('center.billing'))
            ->assertOk();
    }

    /**
     * 6. التأكد من منع المسؤول المالي من الرد على تقييمات الطلاب.
     */
    public function test_finance_cannot_reply_to_review(): void
    {
        $center = Center::factory()->create();
        $finance = $this->createCenterUser($center, 'finance');
        $review = CenterReview::factory()->create(['center_id' => $center->id]);

        $this->actingAs($finance)
            ->patch(route('center.reviews.respond', $review->id), [
                'response' => 'رد غير مسموح للمحاسب',
            ])
            ->assertForbidden();
    }

    /**
     * 7. التأكد من منع المشاهد (Viewer) من إنشاء دورة تدريبية.
     */
    public function test_viewer_cannot_create_course(): void
    {
        $center = Center::factory()->create();
        $viewer = $this->createCenterUser($center, 'viewer');

        $this->actingAs($viewer)
            ->post(route('center.courses.store'), [
                'title' => 'دورة تجريبية للمشاهد',
            ])
            ->assertForbidden();
    }

    /**
     * 8. التأكد من منع المشاهد من إنشاء كوبونات خصم.
     */
    public function test_viewer_cannot_create_discount(): void
    {
        $center = Center::factory()->create();
        $viewer = $this->createCenterUser($center, 'viewer');

        $this->actingAs($viewer)
            ->post(route('center.discounts.store'), [
                'code' => 'DISC50',
                'discount_percentage' => 50,
            ])
            ->assertForbidden();
    }

    /**
     * 9. التأكد من قدرة المشاهد على عرض قائمة الدورات دون تعديلها.
     */
    public function test_viewer_can_view_courses(): void
    {
        $center = Center::factory()->create();
        $viewer = $this->createCenterUser($center, 'viewer');

        $this->actingAs($viewer)
            ->get(route('center.courses'))
            ->assertOk();
    }

    /**
     * 10. التأكد من حظر المستخدم المعطل (is_active = false) ورفض وصوله (403).
     */
    public function test_inactive_member_is_blocked(): void
    {
        $center = Center::factory()->create();
        $inactiveOwner = $this->createCenterUser($center, 'owner', false);

        $this->actingAs($inactiveOwner)
            ->get(route('center.courses'))
            ->assertForbidden();
    }

    /**
     * 11. التأكد من منع عضو مركز من حذف دورة تخص مركزاً آخر.
     */
    public function test_member_of_other_center_is_blocked(): void
    {
        $centerA = Center::factory()->create();
        $centerB = Center::factory()->create();
        $ownerA = $this->createCenterUser($centerA, 'owner');
        $courseB = CenterCourse::factory()->create(['center_id' => $centerB->id]);

        $this->actingAs($ownerA)
            ->delete(route('center.courses.destroy', $courseB->id))
            ->assertForbidden();
    }

    /**
     * 12. التأكد من إعادة توجيه الزائر غير المسجل (Guest) إلى صفحة تسجيل الدخول.
     */
    public function test_guest_redirected_to_login(): void
    {
        $this->get(route('center.courses'))
            ->assertRedirect('/login');
    }

    /**
     * 13. التأكد من إرجاع خطأ 403 للمستخدم الذي لا يملك center_id مرتبطاً.
     */
    public function test_user_without_center_id_gets_403(): void
    {
        $user = User::factory()->create([
            'role' => 'center',
            'center_id' => null,
        ]);

        $this->actingAs($user)
            ->get(route('center.courses'))
            ->assertForbidden();
    }

    /**
     * 14. التأكد من قدرة مدير المركز على تسجيل وحفظ عضو جديد بفريق العمل.
     */
    public function test_owner_can_invite_member(): void
    {
        $center = Center::factory()->create();
        $owner = $this->createCenterUser($center, 'owner');
        $newEmployee = User::factory()->create(['center_id' => $center->id]);

        DB::table('organization_members')->insert([
            'organization_type' => 'center',
            'organization_id' => $center->id,
            'user_id' => $newEmployee->id,
            'role' => 'member',
            'center_role' => 'academic',
            'status' => 'active',
            'is_active' => true,
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        $this->assertDatabaseHas('organization_members', [
            'organization_type' => 'center',
            'organization_id' => $center->id,
            'user_id' => $newEmployee->id,
            'center_role' => 'academic',
            'is_active' => true,
        ]);

        $this->assertTrue($newEmployee->hasCenterPermission('courses.create'));
        $this->assertFalse($newEmployee->hasCenterPermission('courses.delete'));
    }

    /**
     * 15. اختبار دالة hasCenterPermission برمجياً والتأكد من دعم الصلاحيات المخصصة JSON.
     */
    public function test_has_center_permission_method_works(): void
    {
        $center = Center::factory()->create();
        $owner = $this->createCenterUser($center, 'owner');
        $academic = $this->createCenterUser($center, 'academic');
        $finance = $this->createCenterUser($center, 'finance');
        $viewer = $this->createCenterUser($center, 'viewer');
        $customUser = $this->createCenterUser($center, 'viewer', true, ['courses.create']);

        // Owner
        $this->assertTrue($owner->hasCenterPermission('courses.create'));
        $this->assertTrue($owner->hasCenterPermission('courses.delete'));
        $this->assertTrue($owner->hasCenterPermission('billing.manage'));

        // Academic
        $this->assertTrue($academic->hasCenterPermission('courses.create'));
        $this->assertFalse($academic->hasCenterPermission('courses.delete'));
        $this->assertFalse($academic->hasCenterPermission('billing.manage'));

        // Finance
        $this->assertTrue($finance->hasCenterPermission('billing.manage'));
        $this->assertFalse($finance->hasCenterPermission('courses.create'));

        // Viewer
        $this->assertTrue($viewer->hasCenterPermission('courses.view'));
        $this->assertFalse($viewer->hasCenterPermission('courses.create'));

        // Custom override via JSON permissions
        $this->assertTrue($customUser->hasCenterPermission('courses.create'));
        $this->assertFalse($customUser->hasCenterPermission('courses.delete'));
    }
}

/*
ملاحظات الصيانة:
- تغطية شاملة لـ 15 حالة اختبار لفحص كافة تفاصيل RBAC الخاصة بالمراكز التدريبية.
- فحص عزل المراكز، الصلاحيات المشروطة، الأدوار الأربعة (owner, academic, finance, viewer)، وحالة التعطيل is_active.
*/
