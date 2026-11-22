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
    Schema::table('workshops', function (Blueprint $table) {
        $table->text('rejection_reason')->nullable();
        $table->timestamp('rejected_at')->nullable();
        $table->foreignId('rejected_by')
            ->nullable()
            ->constrained('users')
            ->nullOnDelete();

        $table->string('cancelled_by_type', 10)->nullable();
        $table->text('cancellation_reason')->nullable();
        $table->timestamp('cancelled_at')->nullable();
    });
}

public function down(): void
{
    Schema::table('workshops', function (Blueprint $table) {
        $table->dropForeign(['rejected_by']);

        $table->dropColumn([
            'rejection_reason',
            'rejected_at',
            'rejected_by',
            'cancelled_by_type',
            'cancellation_reason',
            'cancelled_at',
        ]);
    });
}
};
