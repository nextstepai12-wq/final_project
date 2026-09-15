<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     * توثيق لإنشاء جدول student_courses المطابق لما هو موجود في Supabase.
     */
    public function up(): void
    {
        // تم التعليق على كود إنشاء الجدول لأن الجدول موجود بالفعل في قاعدة البيانات (Supabase)
        // يتم الاحتفاظ بهذا الملف لغرض التوثيق والتوافق فقط (100% متوافق).
        /*
        Schema::create('student_courses', function (Blueprint $table) {
            $table->id();
            
            // معرف الطالب (Foreign Key لجدول users)
            $table->foreignId('user_id')->constrained('users')->onDelete('cascade');
            
            // معرف المادة من الخطة الدراسية (Foreign Key لجدول study_plan_courses)
            $table->foreignId('study_plan_course_id')->constrained('study_plan_courses')->onDelete('cascade');
            
            // حالة المادة (enrolled، completed، الخ)
            $table->string('status')->default('enrolled');
            
            // تاريخ إكمال المادة (إن وجد)
            $table->timestamp('completed_at')->nullable();
            
            $table->timestamps();
            
            // منع تسجيل نفس المادة مرتين لنفس الطالب
            $table->unique(['user_id', 'study_plan_course_id']);
        });
        */
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        /*
        Schema::dropIfExists('student_courses');
        */
    }
};
