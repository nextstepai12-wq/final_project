<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('student_articles', function (Blueprint $table) {
            $table->string('source', 20)->default('student')->index();
            $table->string('author_name')->nullable();
            $table->string('author_role')->nullable();
            $table->string('read_time', 50)->nullable();
            $table->string('cover_url', 500)->nullable();
        });
    }

    public function down(): void
    {
        Schema::table('student_articles', function (Blueprint $table) {
            $table->dropIndex(['source']);
            $table->dropColumn(['source', 'author_name', 'author_role', 'read_time', 'cover_url']);
        });
    }
};
