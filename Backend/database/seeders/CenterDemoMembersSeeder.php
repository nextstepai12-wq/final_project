<?php

namespace Database\Seeders;

use App\Models\Center;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;

/**
 * Seeder لإنشاء أعضاء تجريبيين بمختلف أدوار المركز التدريبي.
 * الهدف: تيسير تجربة صلاحيات المراكز على البيئات المحلية والتجريبية.
 */
class CenterDemoMembersSeeder extends Seeder
{
    /**
     * تشغيل بذور قاعدة البيانات للأعضاء التجريبيين.
     *
     * @return void
     */
    public function run(): void
    {
        // نربط الأعضاء بالمركز رقم 2 (الذي يحتوي على الدورات والبيانات) أو المركز الأول المتاح
        $center = Center::find(2) ?? Center::first();

        if (!$center) {
            $this->command?->info('لا يوجد مركز، سيتم إنشاء مركز تجريبي.');
            $center = Center::create([
                'id' => 1,
                'name' => 'مركز التدريب التجريبي',
                'name_en' => 'Demo Training Center',
                'status' => 'active',
            ]);
        }

        $members = [
            [
                'email' => 'owner@demo.com',
                'name' => 'مدير المركز التجريبي',
                'role' => 'owner',
            ],
            [
                'email' => 'academic@demo.com',
                'name' => 'المشرف الأكاديمي التجريبي',
                'role' => 'academic',
            ],
            [
                'email' => 'finance@demo.com',
                'name' => 'المسؤول المالي التجريبي',
                'role' => 'finance',
            ],
            [
                'email' => 'viewer@demo.com',
                'name' => 'المشاهد التجريبي',
                'role' => 'viewer',
            ],
        ];

        foreach ($members as $memberData) {
            $user = User::firstOrCreate(
                ['email' => $memberData['email']],
                [
                    'name' => $memberData['name'],
                    'password' => Hash::make('password'),
                    'role' => 'center',
                    'center_id' => $center->id,
                    'email_verified_at' => now(),
                ]
            );

            // نحدث center_id للمستخدم إذا كان موجوداً مسبقاً
            $user->update([
                'center_id' => $center->id,
                'role' => 'center',
            ]);

            // إضافة أو تحديث العضوية في organization_members
            DB::table('organization_members')->updateOrInsert(
                [
                    'organization_type' => 'center',
                    'organization_id' => $center->id,
                    'user_id' => $user->id,
                ],
                [
                    'role' => 'member',
                    'center_role' => $memberData['role'],
                    'status' => 'active',
                    'is_active' => true,
                    'joined_at' => now(),
                    'updated_at' => now(),
                ]
            );
        }

        $this->command?->info('تم إنشاء وتجهيز الأعضاء التجريبيين للمركز بنجاح.');
    }
}

/*
ملاحظات الصيانة:
- يتيح هذا الـ Seeder تجربة تسجيل الدخول بحسابات تمثل الأدوار الأربعة:
  owner@demo.com (المدير)
  academic@demo.com (المشرف الأكاديمي)
  finance@demo.com (المسؤول المالي)
  viewer@demo.com (المشاهد)
- كلمة المرور الموحدة: password
- لا يتم استدعاء هذا الملف تلقائياً في DatabaseSeeder بل يدوياً عند الطلب.
*/
