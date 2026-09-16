<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('scholarships', function (Blueprint $table) {
            if (!Schema::hasColumn('scholarships', 'deadline')) {
                $table->string('deadline')->nullable();
            }
            if (!Schema::hasColumn('scholarships', 'apply_url')) {
                $table->string('apply_url')->nullable();
            }
            if (!Schema::hasColumn('scholarships', 'country')) {
                $table->string('country')->nullable()->default('saudi');
            }
            if (!Schema::hasColumn('scholarships', 'is_external')) {
                $table->boolean('is_external')->default(false);
            }
        });
    }

    public function down(): void
    {
        Schema::table('scholarships', function (Blueprint $table) {
            $columnsToDrop = [];
            foreach (['deadline', 'apply_url', 'country', 'is_external'] as $column) {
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
