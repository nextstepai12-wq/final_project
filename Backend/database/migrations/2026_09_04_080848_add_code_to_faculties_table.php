<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/**
 * ==============================================================================
 * إضافة عمود code لجدول الكليات (faculties)
 * ==============================================================================
 * الوظيفة: إضافة رمز مختصر للكلية (مثل: ENG) بدون التعديل على الـ migration الأصلي
 */
return new class extends Migration
{
    public function up(): void
    {
        Schema::table('faculties', function (Blueprint $table) {

            // نتأكد إنه العمود مش موجود أصلاً قبل ما نضيفه
            // (تجنبًا لخطأ "column already exists" لو انضاف قبل كذا)
            if (!Schema::hasColumn('faculties', 'code')) {
                $table->string('code')->nullable()->after('name');
            }
        });

        // الـ unique index بنضيفه بخطوة منفصلة، بعد ما نتأكد إنه مش موجود أصلاً
        $indexExists = collect(
            \DB::select("SELECT indexname FROM pg_indexes WHERE tablename = 'faculties'")
        )->contains(fn ($row) => $row->indexname === 'faculties_university_id_code_unique');

        if (!$indexExists) {
            Schema::table('faculties', function (Blueprint $table) {
                $table->unique(['university_id', 'code']);
            });
        }
    }

    public function down(): void
    {
        Schema::table('faculties', function (Blueprint $table) {

            // لازم نحذف الـ unique index الأول قبل حذف العمود
            $table->dropUnique(['university_id', 'code']);

            $table->dropColumn('code');
        });
    }
};
