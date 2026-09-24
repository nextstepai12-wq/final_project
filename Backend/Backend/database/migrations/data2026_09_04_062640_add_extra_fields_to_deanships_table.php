<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('deanships', function (Blueprint $table) {
            // رمز العمادة (اختياري)، مثال: ENG
            $table->string('code')->nullable()->after('name');

            // رقم هاتف العمادة (اختياري)
            $table->string('phone')->nullable()->after('email');

            // الأقسام العلمية التابعة للعمادة — مخزّنة كـ JSON (array من نصوص)
            $table->json('departments')->nullable()->after('description');

            // حالة العمادة: مسودة أو منشورة
            $table->string('status')->default('published')->after('departments');
        });
    }

    public function down(): void
    {
        Schema::table('deanships', function (Blueprint $table) {
            $table->dropColumn(['code', 'phone', 'departments', 'status']);
        });
    }
};
