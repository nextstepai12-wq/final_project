<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
return new class extends Migration
{
    public function up(): void
    {
        Schema::create('organization_invitations', function (Blueprint $table) {
            $table->id();

            // university / center
            $table->string('organization_type');

            // ID of university or center
            $table->unsignedBigInteger('organization_id');

            // Invited person's email
            $table->string('email');

            // admin / editor
            $table->string('role');

            // Store hashed invitation token
            $table->string('token_hash')->unique();

            // User who sent the invitation
            $table->foreignId('invited_by')
                ->constrained('users')
                ->cascadeOnDelete();

            $table->timestamp('expires_at');

            $table->timestamp('accepted_at')->nullable();

            // pending / accepted / expired / cancelled
            $table->string('status')->default('pending');

            $table->timestamps();

            $table->index(
                ['organization_type', 'organization_id'],
                'organization_invitation_lookup_index'
            );

            $table->index(
                ['email', 'organization_type', 'organization_id'],
                'organization_invitation_email_index'
            );
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('organization_invitations');
    }
};
