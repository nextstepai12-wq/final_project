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
      Schema::create('workshops', function (Blueprint $t) {
    $t->id();
    $t->foreignId('center_id')->nullable()->constrained('centers')->nullOnDelete(); // null = المنصة
    $t->string('source')->default('platform');      // platform | center
    $t->string('title');
    $t->string('slug')->unique();
    $t->text('description')->nullable();
    $t->string('category')->nullable();
    $t->string('instructor_name')->nullable();
    $t->string('delivery_mode')->default('onsite'); // onsite | online | hybrid
    $t->string('location')->nullable();
    $t->string('meeting_url')->nullable();
    $t->timestamp('starts_at');
    $t->timestamp('ends_at')->nullable();
    $t->unsignedInteger('capacity')->nullable();
    $t->decimal('price', 10, 2)->default(0);
    $t->string('currency', 3)->default('ILS');
    $t->string('status')->default('draft'); // draft | pending_review | published | cancelled | completed
    $t->foreignId('created_by')->nullable()->constrained('users')->nullOnDelete();
    $t->timestamp('published_at')->nullable();
    $t->timestamps();

    $t->index(['status', 'starts_at']);
    $t->index('center_id');
});

Schema::create('workshop_registrations', function (Blueprint $t) {
    $t->id();
    $t->foreignId('workshop_id')->constrained()->cascadeOnDelete();
    $t->foreignId('user_id')->constrained()->cascadeOnDelete();
    $t->string('status')->default('registered'); // registered | attended | cancelled
    $t->timestamps();
    $t->unique(['workshop_id', 'user_id']);
});
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('workshops');
    }
};
