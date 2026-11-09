<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

/**
 * ==============================================================================
 * تعديل جدول majors — نسخة آمنة لـ PostgreSQL
 * ==============================================================================
 * بتتأكد أولاً هل الـ foreign key موجود فعلاً قبل ما تحاول تحذفه،
 * عشان تتفادى خطأ "constraint does not exist" مثل اللي طلعلك.
 */
return new class extends Migration
{
    public function up(): void
{
    if (DB::getDriverName() !== 'pgsql') {
        return;
    }

    // خطوة 1: حذف الـ foreign keys فقط إذا كانت موجودة فعلاً
    $this->dropForeignIfExists('majors', 'majors_faculty_id_foreign');
    $this->dropForeignIfExists('majors', 'majors_deanship_id_foreign');

    // ... باقي الكود كما هو
}

public function down(): void
{
    if (DB::getDriverName() !== 'pgsql') {
        return;
    }

    // ... باقي الكود كما هو
}

    /**
     * تتأكد إن القيد (foreign key constraint) موجود فعلاً بقاعدة بيانات PostgreSQL
     * قبل ما تحاول تحذفه، عشان تتفادى SQLSTATE[42704].
     */
    private function dropForeignIfExists(string $table, string $constraintName): void
    {

     if (DB::getDriverName() !== 'pgsql') {
        return;
    }
        $exists = DB::selectOne("
            SELECT 1
            FROM information_schema.table_constraints
            WHERE table_name = ?
              AND constraint_name = ?
              AND constraint_type = 'FOREIGN KEY'
        ", [$table, $constraintName]);

        if ($exists) {
            Schema::table($table, function (Blueprint $tableBlueprint) use ($constraintName) {
                $tableBlueprint->dropForeign($constraintName);
            });
        }
    }
};
