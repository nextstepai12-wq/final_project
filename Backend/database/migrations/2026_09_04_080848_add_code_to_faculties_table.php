<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('faculties', function (Blueprint $table) {
            if (! Schema::hasColumn('faculties', 'code')) {
                $table->string('code')->nullable()->after('name');
            }
        });

        if (! Schema::hasIndex('faculties', 'faculties_university_id_code_unique')) {
            Schema::table('faculties', function (Blueprint $table) {
                $table->unique(['university_id', 'code']);
            });
        }
    }

    public function down(): void
    {
        if (Schema::hasIndex('faculties', 'faculties_university_id_code_unique')) {
            Schema::table('faculties', function (Blueprint $table) {
                $table->dropUnique(['university_id', 'code']);
            });
        }

        if (Schema::hasColumn('faculties', 'code')) {
            Schema::table('faculties', function (Blueprint $table) {
                $table->dropColumn('code');
            });
        }
    }
};
