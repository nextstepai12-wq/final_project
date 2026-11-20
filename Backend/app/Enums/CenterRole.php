<?php

namespace App\Enums;

/**
 * أدوار المركز التدريبي
 * الوصف: تحدد صلاحيات المستخدم داخل مركز تدريبي واحد
 */
enum CenterRole: string
{
    case OWNER = 'owner';         // مدير المركز — كل شيء
    case ACADEMIC = 'academic';   // مشرف أكاديمي — الدورات والشهادات
    case FINANCE = 'finance';     // مالي — الفواتير فقط
    case VIEWER = 'viewer';       // مشاهد — قراءة فقط

    /**
     * الهدف: اسم الدور بالعربية للعرض
     *
     * @return string
     */
    public function label(): string
    {
        return match($this) {
            self::OWNER => 'مدير المركز',
            self::ACADEMIC => 'مشرف أكاديمي',
            self::FINANCE => 'مسؤول مالي',
            self::VIEWER => 'مشاهد',
        };
    }

    /**
     * الهدف: الصلاحيات الافتراضية لكل دور
     * المخرجات: مصفوفة من السلاسل النصية
     *
     * @return array<int, string>
     */
    public function permissions(): array
    {
        return match($this) {
   self::OWNER => [
    'courses.view', 'courses.create', 'courses.edit', 'courses.delete', 'courses.submit',
    'students.view', 'students.enroll', 'students.edit', 'students.delete',
    'certs.view', 'certs.issue', 'certs.revoke',
    'reviews.view', 'reviews.respond', 'reviews.reply', 'reviews.delete',
    'discounts.view', 'discounts.create', 'discounts.delete', 'discounts.manage',
    'support.view', 'support.reply', 'support.create',
    'billing.view', 'billing.manage',
    'team.view', 'team.invite', 'team.edit_role', 'team.remove',
    'settings.view', 'settings.update', 'settings.edit',
    'profile.view', 'profile.edit',
    'reports.view', 'qualifications.view', 'qualifications.create',
    'promotions.view', 'promotions.create', 'promotions.manage',

    'workshops.view', 'workshops.create', 'workshops.edit', 'workshops.delete', 'workshops.submit',
],
            self::ACADEMIC => [
                'courses.view', 'courses.create', 'courses.edit', 'courses.publish','courses.submit',
                'students.view', 'students.enroll', 'students.edit',
                'certs.view', 'certs.issue',
                'reviews.view', 'reviews.respond',
                'discounts.view', 'discounts.create',
                'support.view', 'support.reply',
                'reports.view',
                'qualifications.view',  'qualifications.create',
                'promotions.view',
                'team.view',
                'workshops.view', 'workshops.create', 'workshops.edit', 'workshops.submit',
            ],
            self::FINANCE => [
                'courses.view',
                'students.view',
                'billing.view', 'billing.manage',
                'reports.view',
                'team.view',
            ],
            self::VIEWER => [
                'courses.view',
                'students.view',
                'certs.view',
                'reviews.view',
                'billing.view',
                'reports.view',
                'team.view',
            ],
        };
    }
}

/*
ملاحظات الصيانة:
- تعريف أدوار موظفي المركز التدريبي والصلاحيات المرتبطة بكل دور.
- يتيح هذا الـ Enum تحديد مصفوفة الصلاحيات الافتراضية والاسم المعرب لكل دور.
- متوافق مع معايير RBAC للمركز.
*/
