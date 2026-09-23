<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('invitation_verification_codes', function (Blueprint $table) {
            $table->id();
            $table->foreignId('organization_invitation_id')
                ->constrained('organization_invitations')
                ->cascadeOnDelete();
            $table->string('email');
            $table->string('code');
            $table->timestamp('code_expires_at');
            $table->string('verify_token')->nullable();
            $table->timestamp('verify_token_expires_at')->nullable();
            $table->timestamp('verified_at')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('invitation_verification_codes');
    }
};
