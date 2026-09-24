<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
return new class extends Migration
{
    public function up(): void
    {
        Schema::create('organization_members', function (Blueprint $table) {
            $table->id();

            // university / center
            $table->string('organization_type');

            // ID of university or center
            $table->unsignedBigInteger('organization_id');

            // Actual user account
            $table->foreignId('user_id')
                ->constrained('users')
                ->cascadeOnDelete();

            // admin / editor
            $table->string('role');

            // active / inactive
            $table->string('status')->default('active');

            $table->timestamp('invited_at')->nullable();
            $table->timestamp('joined_at')->nullable();

            $table->timestamps();

            $table->unique(
                ['organization_type', 'organization_id', 'user_id'],
                'organization_member_unique'
            );

            $table->index(
                ['organization_type', 'organization_id'],
                'organization_lookup_index'
            );
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('organization_members');
    }
};
