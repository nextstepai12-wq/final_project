<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/**
 * هجرة إضافة أدوار وصلاحيات المراكز التدريبية لجدول أعضاء المنظمات.
 */
return new class extends Migration
{
    /**
     * تنفيذ الهجرة وإضافة الأعمدة الجديدة لدعم RBAC في المراكز.
     */
    public function up(): void
    {
        Schema::table('organization_members', function (Blueprint $table) {
            if (!Schema::hasColumn('organization_members', 'center_role')) {
                $table->string('center_role', 30)->default('viewer')->after('role');
            }
            if (!Schema::hasColumn('organization_members', 'permissions')) {
                $table->json('permissions')->nullable()->after('center_role');
            }
            if (!Schema::hasColumn('organization_members', 'is_active')) {
                $table->boolean('is_active')->default(true)->after('status');
            }
        });
    }

    /**
     * التراجع عن الهجرة وحذف الأعمدة المضافة.
     */
    public function down(): void
    {
        Schema::table('organization_members', function (Blueprint $table) {
            if (Schema::hasColumn('organization_members', 'is_active')) {
                $table->dropColumn('is_active');
            }
            if (Schema::hasColumn('organization_members', 'permissions')) {
                $table->dropColumn('permissions');
            }
            if (Schema::hasColumn('organization_members', 'center_role')) {
                $table->dropColumn('center_role');
            }
        });
    }
};

/*
ملاحظات الصيانة:
- تم فصل center_role عن role الجامعات لضمان استقلالية نظام صلاحيات مراكز التدريب وعدم تداخله مع الجامعات.
- عمود permissions يدعم تخزين مصفوفة JSON للصلاحيات الاستثنائية لكل عضو.
- عمود is_active يتحكم في إيقاف أو تفعيل عضوية الموظف في المركز بشكل فوري.
*/
