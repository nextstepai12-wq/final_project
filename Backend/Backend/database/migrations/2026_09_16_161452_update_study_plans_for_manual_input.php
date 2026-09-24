<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        //
        Schema::table('study_plans', function (Blueprint $table) {
    $table->string('source_pdf_path')->nullable()->change();
    $table->string('source_pdf_original_name')->nullable()->change();

    $table->enum('input_method', ['ai', 'manual'])
        ->default('manual')
        ->after('source_pdf_original_name');
});
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        //
    }
};
