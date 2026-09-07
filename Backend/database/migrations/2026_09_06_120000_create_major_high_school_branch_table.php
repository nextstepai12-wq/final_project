<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('major_high_school_branch', function (Blueprint $table) {
            $table->foreignId('major_id')->constrained('majors')->cascadeOnDelete();
            $table->foreignId('high_school_branch_id')->constrained('high_school_branches')->cascadeOnDelete();
            $table->primary(['major_id', 'high_school_branch_id']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('major_high_school_branch');
    }
};
