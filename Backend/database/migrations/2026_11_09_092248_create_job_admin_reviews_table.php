<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (Schema::hasTable('job_admin_reviews')) {
            return;
        }

        Schema::create('job_admin_reviews', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('job_id')->unique();   // يشير لـ career_jobs.id
            $table->string('status', 20)->default('hidden');  // hidden | featured
            $table->text('note')->nullable();
            $table->foreignId('reviewed_by')->nullable()->constrained('users')->nullOnDelete();
            $table->timestamp('reviewed_at')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('job_admin_reviews');
    }
};
