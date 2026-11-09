<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('student_articles', function (Blueprint $table) {
            if (! Schema::hasColumn('student_articles', 'content')) {
                $table->longText('content')->nullable();
            }
            if (! Schema::hasColumn('student_articles', 'user_id')) {
                $table->foreignId('user_id')->nullable()->constrained('users')->nullOnDelete();
            }
            if (! Schema::hasColumn('student_articles', 'status')) {
                $table->string('status', 20)->default('pending')->index();
            }
            if (! Schema::hasColumn('student_articles', 'rejection_reason')) {
                $table->text('rejection_reason')->nullable();
            }
            if (! Schema::hasColumn('student_articles', 'reviewed_by')) {
                $table->foreignId('reviewed_by')->nullable()->constrained('users')->nullOnDelete();
            }
            if (! Schema::hasColumn('student_articles', 'reviewed_at')) {
                $table->timestamp('reviewed_at')->nullable();
            }
        });
    }

    public function down(): void
    {
        Schema::table('student_articles', function (Blueprint $table) {
            foreach (['reviewed_by', 'user_id'] as $fk) {
                if (Schema::hasColumn('student_articles', $fk)) {
                    $table->dropConstrainedForeignId($fk);
                }
            }
            foreach (['reviewed_at', 'rejection_reason', 'status', 'content'] as $col) {
                if (Schema::hasColumn('student_articles', $col)) {
                    $table->dropColumn($col);
                }
            }
        });
    }
};
