<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (! Schema::hasTable('center_course_forms')) {
            Schema::create('center_course_forms', function (Blueprint $table) {
                $table->id();
                $table->unsignedBigInteger('center_course_id')->unique();
                $table->string('title')->nullable();
                $table->text('intro')->nullable();
                $table->json('fields');                       // [{key,label,type,required,options}]
                $table->boolean('is_active')->default(true);
                $table->timestamps();
            });
        }

        if (! Schema::hasTable('center_form_submissions')) {
            Schema::create('center_form_submissions', function (Blueprint $table) {
                $table->id();
                $table->unsignedBigInteger('center_id');
                $table->unsignedBigInteger('center_course_id');
                $table->unsignedBigInteger('user_id');
                $table->unsignedBigInteger('center_enrollment_id')->nullable();
                $table->json('answers');                      // {key: {label, value}}
                $table->timestamps();
                $table->index(['center_course_id', 'created_at']);
            });
        }
    }

    public function down(): void
    {
        Schema::dropIfExists('center_form_submissions');
        Schema::dropIfExists('center_course_forms');
    }
};
