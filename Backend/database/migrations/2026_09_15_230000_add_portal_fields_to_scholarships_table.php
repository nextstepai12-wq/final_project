<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('scholarships', function (Blueprint $table) {
            if (!Schema::hasColumn('scholarships', 'provider')) {
                $table->string('provider')->nullable()->after('title');
            }
            if (!Schema::hasColumn('scholarships', 'location')) {
                $table->string('location')->nullable()->after('country');
            }
            if (!Schema::hasColumn('scholarships', 'benefits')) {
                $table->json('benefits')->nullable()->after('description');
            }
            if (!Schema::hasColumn('scholarships', 'eligibility')) {
                $table->json('eligibility')->nullable()->after('benefits');
            }
            if (!Schema::hasColumn('scholarships', 'documents')) {
                $table->json('documents')->nullable()->after('eligibility');
            }
            if (!Schema::hasColumn('scholarships', 'steps')) {
                $table->json('steps')->nullable()->after('documents');
            }
        });
    }

    public function down(): void
    {
        Schema::table('scholarships', function (Blueprint $table) {
            $columnsToDrop = [];
            foreach (['provider', 'location', 'benefits', 'eligibility', 'documents', 'steps'] as $column) {
                if (Schema::hasColumn('scholarships', $column)) {
                    $columnsToDrop[] = $column;
                }
            }
            if (!empty($columnsToDrop)) {
                $table->dropColumn($columnsToDrop);
            }
        });
    }
};
