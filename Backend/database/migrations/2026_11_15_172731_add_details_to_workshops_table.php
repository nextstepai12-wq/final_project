<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('workshops', function (Blueprint $t) {
            $t->string('level')->nullable();            // مبتدئ / متوسط / متقدم / كافة المستويات
            $t->string('instructor_role')->nullable();  // مسمى المحاضر
            $t->string('thumbnail')->nullable();        // رابط كامل أو مسار داخل storage
            $t->string('youtube_id')->nullable();       // معرّف أو رابط الفيديو (للورشات المسجلة)
            $t->string('duration')->nullable();         // مثال: 2:15:00
            $t->json('topics')->nullable();             // ["محور 1","محور 2",...]
        });
    }

    public function down(): void
    {
        Schema::table('workshops', function (Blueprint $t) {
            $t->dropColumn(['level', 'instructor_role', 'thumbnail', 'youtube_id', 'duration', 'topics']);
        });
    }
};
