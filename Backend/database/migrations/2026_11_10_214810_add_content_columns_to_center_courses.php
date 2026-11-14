<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * learning_outcomes : ["نقطة 1", "نقطة 2", ...]
     * prerequisites     : ["متطلب 1", "متطلب 2", ...]
     * syllabus          : [{"title":"الوحدة الأولى","hours":6,"lessons":["درس 1","درس 2"]}, ...]
     */
    public function up(): void
    {
        Schema::table('center_courses', function (Blueprint $table) {
            if (! Schema::hasColumn('center_courses', 'learning_outcomes')) {
                $table->json('learning_outcomes')->nullable();
            }
            if (! Schema::hasColumn('center_courses', 'prerequisites')) {
                $table->json('prerequisites')->nullable();
            }
            if (! Schema::hasColumn('center_courses', 'syllabus')) {
                $table->json('syllabus')->nullable();
            }
        });
    }

    public function down(): void
    {
        Schema::table('center_courses', function (Blueprint $table) {
            $table->dropColumn(['learning_outcomes', 'prerequisites', 'syllabus']);
        });
    }
};
