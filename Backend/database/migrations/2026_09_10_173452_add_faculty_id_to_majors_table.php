<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('majors', function (Blueprint $table) {
            // إضافة العمود فقط إذا لم يكن موجوداً
            if (!Schema::hasColumn('majors', 'faculty_id')) {
                $table->foreignId('faculty_id')
                    ->nullable()
                    ->after('deanship_id')
                    ->constrained('faculties')
                    ->nullOnDelete(); // في حال حذف الكلية لا يتم حذف التخصص، بل تتغير قيمته إلى null
            }
        });
    }

    public function down(): void
    {
        Schema::table('majors', function (Blueprint $table) {
            if (Schema::hasColumn('majors', 'faculty_id')) {
                $table->dropForeign(['faculty_id']);
                $table->dropColumn('faculty_id');
            }
        });
    }
};
