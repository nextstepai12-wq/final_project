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
        // خطوة 1: حذف الـ foreign keys فقط إذا كانت موجودة فعلاً
        $this->dropForeignIfExists('majors', 'majors_faculty_id_foreign');
        $this->dropForeignIfExists('majors', 'majors_deanship_id_foreign');

        // خطوة 2: حذف العمودين إذا كانوا موجودين
        Schema::table('majors', function (Blueprint $table) {
            if (Schema::hasColumn('majors', 'faculty_id')) {
                $table->dropColumn('faculty_id');
            }

            if (Schema::hasColumn('majors', 'deanship_id')) {
                $table->dropColumn('deanship_id');
            }
        });

        // خطوة 3: إضافة deanship_id من جديد، إجباري (NOT NULL) من الأول
        Schema::table('majors', function (Blueprint $table) {
            $table->foreignId('deanship_id')
                ->after('id')
                ->constrained('deanships')
                ->cascadeOnDelete();
        });
    }

    public function down(): void
    {
        $this->dropForeignIfExists('majors', 'majors_deanship_id_foreign');

        Schema::table('majors', function (Blueprint $table) {
            if (Schema::hasColumn('majors', 'deanship_id')) {
                $table->dropColumn('deanship_id');
            }
        });

        Schema::table('majors', function (Blueprint $table) {
            $table->foreignId('deanship_id')
                ->nullable()
                ->after('id')
                ->constrained('deanships')
                ->cascadeOnDelete();

            $table->foreignId('faculty_id')
                ->nullable()
                ->after('deanship_id')
                ->constrained('faculties')
                ->cascadeOnDelete();
        });
    }

    /**
     * تتأكد إن القيد (foreign key constraint) موجود فعلاً بقاعدة بيانات PostgreSQL
     * قبل ما تحاول تحذفه، عشان تتفادى SQLSTATE[42704].
     */
    private function dropForeignIfExists(string $table, string $constraintName): void
    {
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
