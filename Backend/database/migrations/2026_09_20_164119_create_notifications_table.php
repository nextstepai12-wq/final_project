<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('notifications', function (Blueprint $table) {
            $table->id();

            // الجامعة صاحبة الإشعار (عدّل اسم الجدول/العمود إذا جدول الجامعات عندك مختلف)
            $table->foreignId('university_id')
                ->constrained('universities')
                ->cascadeOnDelete();

            // تصنيف الإشعار: يطابق data-category بالفرونت (students / tickets / programs / system / team)
            $table->enum('category', [
                'students',
                'tickets',
                'programs',
                'system',
                'team',
                'billing',
            ]);

            $table->string('title')->nullable();   // بعض الإشعارات بدون عنوان بالتصميم الحالي
            $table->text('description');

            $table->boolean('is_read')->default(false);

            // بيانات إضافية اختيارية (مثلاً: ticket_id, program_id, student_id...) لو حبيت تربط الإشعار بسجل معيّن
            $table->json('meta')->nullable();

            $table->timestamps();

            $table->index(['university_id', 'is_read']);
            $table->index(['university_id', 'category']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('notifications');
    }
};
