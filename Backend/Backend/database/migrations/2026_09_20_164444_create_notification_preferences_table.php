<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('notification_preferences', function (Blueprint $table) {
            $table->id();

            $table->foreignId('university_id')
                ->unique() // سطر واحد لكل جامعة
                ->constrained('universities')
                ->cascadeOnDelete();

            // تطابق التوجلز الموجودة بالمودال (notifPrefsModal)
            $table->boolean('students_recommendations')->default(true); // توصيات الطلاب
            $table->boolean('tickets')->default(true);                  // تذاكر الدعم الفني
            $table->boolean('programs')->default(true);                 // البرامج الأكاديمية
            $table->boolean('team')->default(false);                    // الفريق
            $table->boolean('billing')->default(true);                  // الاشتراك والفوترة
            $table->boolean('weekly_summary')->default(true);           // الملخص الأسبوعي

            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('notification_preferences');
    }
};
