<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        $this->createIfMissing('center_courses', function (Blueprint $table): void {
            $table->id();
            $table->foreignId('center_id')->constrained('centers')->cascadeOnDelete();
            $table->foreignId('created_by')->nullable()->constrained('users')->nullOnDelete();
            $table->string('title');
            $table->string('slug')->nullable();
            $table->text('description')->nullable();
            $table->string('category')->nullable();
            $table->string('level')->nullable();
            $table->string('delivery_mode')->nullable();
            $table->unsignedInteger('duration')->nullable();
            $table->string('duration_unit')->nullable();
            $table->unsignedInteger('capacity')->nullable();
            $table->decimal('price', 12, 2)->nullable();
            $table->string('currency', 3)->nullable();
            $table->timestamp('starts_at')->nullable();
            $table->timestamp('ends_at')->nullable();
            $table->string('status')->default('draft');
            $table->timestamp('published_at')->nullable();
            $table->timestamps();
            $table->index(['center_id', 'status']);
            $table->index(['center_id', 'created_at']);
        });

        $this->createIfMissing('center_students', function (Blueprint $table): void {
            $table->id();
            $table->foreignId('center_id')->constrained('centers')->cascadeOnDelete();
            $table->foreignId('user_id')->nullable()->constrained('users')->nullOnDelete();
            $table->string('name');
            $table->string('email')->nullable();
            $table->string('phone')->nullable();
            $table->string('student_number')->nullable();
            $table->string('source')->nullable();
            $table->string('status')->default('active');
            $table->text('notes')->nullable();
            $table->timestamps();
            $table->index(['center_id', 'status']);
            $table->index(['center_id', 'created_at']);
        });

        $this->createIfMissing('center_enrollments', function (Blueprint $table): void {
            $table->id();
            $table->foreignId('center_student_id')->constrained('center_students')->cascadeOnDelete();
            $table->foreignId('center_course_id')->constrained('center_courses')->cascadeOnDelete();
            $table->string('status')->default('enrolled');
            $table->timestamp('enrolled_at')->nullable();
            $table->timestamp('completed_at')->nullable();
            $table->decimal('final_grade', 5, 2)->nullable();
            $table->timestamps();
            $table->index(['center_course_id']);
            $table->index(['status']);
        });

        $this->createIfMissing('center_certificates', function (Blueprint $table): void {
            $table->id();
            $table->foreignId('center_enrollment_id')->constrained('center_enrollments')->cascadeOnDelete();
            $table->string('certificate_number')->nullable();
            $table->string('file_path')->nullable();
            $table->string('status')->default('pending');
            $table->timestamp('issued_at')->nullable();
            $table->timestamp('expires_at')->nullable();
            $table->timestamps();
            $table->index(['status']);
        });

        $this->createIfMissing('center_reviews', function (Blueprint $table): void {
            $table->id();
            $table->foreignId('center_id')->constrained('centers')->cascadeOnDelete();
            $table->foreignId('user_id')->nullable()->constrained('users')->nullOnDelete();
            $table->foreignId('center_course_id')->nullable()->constrained('center_courses')->nullOnDelete();
            $table->unsignedTinyInteger('rating')->nullable();
            $table->text('comment')->nullable();
            $table->text('response')->nullable();
            $table->string('status')->default('published');
            $table->timestamp('responded_at')->nullable();
            $table->timestamps();
            $table->index(['center_id', 'status']);
            $table->index(['center_id', 'created_at']);
        });

        $this->createIfMissing('center_discounts', function (Blueprint $table): void {
            $table->id();
            $table->foreignId('center_id')->constrained('centers')->cascadeOnDelete();
            $table->foreignId('center_course_id')->nullable()->constrained('center_courses')->nullOnDelete();
            $table->string('code');
            $table->string('type');
            $table->decimal('amount', 12, 2);
            $table->string('currency', 3)->nullable();
            $table->unsignedInteger('usage_limit')->nullable();
            $table->unsignedInteger('usage_count')->default(0);
            $table->timestamp('starts_at')->nullable();
            $table->timestamp('ends_at')->nullable();
            $table->boolean('is_active')->default(true);
            $table->timestamps();
            $table->index(['center_id', 'created_at']);
            $table->index(['center_course_id']);
        });

        $this->createIfMissing('center_promotions', function (Blueprint $table): void {
            $table->id();
            $table->foreignId('center_id')->constrained('centers')->cascadeOnDelete();
            $table->foreignId('center_course_id')->nullable()->constrained('center_courses')->nullOnDelete();
            $table->string('title');
            $table->text('description')->nullable();
            $table->string('image_path')->nullable();
            $table->string('call_to_action_url')->nullable();
            $table->string('status')->default('draft');
            $table->timestamp('starts_at')->nullable();
            $table->timestamp('ends_at')->nullable();
            $table->timestamps();
            $table->index(['center_id', 'status']);
            $table->index(['center_id', 'created_at']);
        });

        $this->createIfMissing('center_invoices', function (Blueprint $table): void {
            $table->id();
            $table->foreignId('center_id')->constrained('centers')->cascadeOnDelete();
            $table->unsignedBigInteger('center_subscription_id')->nullable();
            $table->string('invoice_number')->nullable();
            $table->decimal('subtotal', 12, 2)->default(0);
            $table->decimal('tax_amount', 12, 2)->default(0);
            $table->decimal('discount_amount', 12, 2)->default(0);
            $table->decimal('total_amount', 12, 2)->default(0);
            $table->string('currency', 3)->nullable();
            $table->string('status')->default('pending');
            $table->timestamp('issued_at')->nullable();
            $table->timestamp('due_at')->nullable();
            $table->timestamp('paid_at')->nullable();
            $table->timestamps();
            $table->index(['center_id', 'status']);
            $table->index(['center_id', 'created_at']);
        });

        $this->createIfMissing('center_payments', function (Blueprint $table): void {
            $table->id();
            $table->foreignId('center_id')->constrained('centers')->cascadeOnDelete();
            $table->foreignId('center_invoice_id')->nullable()->constrained('center_invoices')->nullOnDelete();
            $table->string('provider')->nullable();
            $table->string('provider_reference')->nullable();
            $table->string('payment_method')->nullable();
            $table->decimal('amount', 12, 2);
            $table->string('currency', 3)->nullable();
            $table->string('status')->default('pending');
            $table->timestamp('paid_at')->nullable();
            $table->json('metadata')->nullable();
            $table->timestamps();
            $table->index(['center_id', 'status']);
            $table->index(['center_id', 'created_at']);
        });

        $this->createIfMissing('center_support_tickets', function (Blueprint $table): void {
            $table->id();
            $table->foreignId('center_id')->constrained('centers')->cascadeOnDelete();
            $table->foreignId('created_by')->nullable()->constrained('users')->nullOnDelete();
            $table->foreignId('assigned_to')->nullable()->constrained('users')->nullOnDelete();
            $table->string('ticket_number')->nullable();
            $table->string('subject');
            $table->string('category')->nullable();
            $table->string('priority')->default('normal');
            $table->string('status')->default('open');
            $table->timestamp('closed_at')->nullable();
            $table->timestamps();
            $table->index(['center_id', 'status']);
            $table->index(['center_id', 'created_at']);
        });

        $this->createIfMissing('center_qualifications', function (Blueprint $table): void {
            $table->id();
            $table->foreignId('center_id')->constrained('centers')->cascadeOnDelete();
            $table->foreignId('reviewed_by')->nullable()->constrained('users')->nullOnDelete();
            $table->string('type');
            $table->string('title');
            $table->string('file_path')->nullable();
            $table->string('status')->default('pending');
            $table->text('review_notes')->nullable();
            $table->timestamp('expires_at')->nullable();
            $table->timestamp('reviewed_at')->nullable();
            $table->timestamps();
            $table->index(['center_id', 'status']);
            $table->index(['center_id', 'created_at']);
        });

        $this->createIfMissing('center_attendance', function (Blueprint $table): void {
            $table->id();
            $table->foreignId('center_id')->constrained('centers')->cascadeOnDelete();
            $table->foreignId('center_course_id')->nullable()->constrained('center_courses')->nullOnDelete();
            $table->foreignId('center_enrollment_id')->nullable()->constrained('center_enrollments')->nullOnDelete();
            $table->foreignId('center_student_id')->nullable()->constrained('center_students')->nullOnDelete();
            $table->string('status')->default('present');
            $table->timestamp('attended_at')->nullable();
            $table->timestamps();
            $table->index(['center_id', 'status']);
            $table->index(['center_id', 'created_at']);
        });

        $this->createIfMissing('center_audit_logs', function (Blueprint $table): void {
            $table->id();
            $table->foreignId('center_id')->constrained('centers')->cascadeOnDelete();
            $table->foreignId('user_id')->nullable()->constrained('users')->nullOnDelete();
            $table->string('action');
            $table->string('model_type')->nullable();
            $table->unsignedBigInteger('model_id')->nullable();
            $table->json('old_values')->nullable();
            $table->json('new_values')->nullable();
            $table->ipAddress('ip_address')->nullable();
            $table->text('user_agent')->nullable();
            $table->timestamp('created_at')->useCurrent();
            $table->index(['center_id', 'action']);
            $table->index(['center_id', 'created_at']);
            $table->index(['model_type', 'model_id']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('center_audit_logs');
        Schema::dropIfExists('center_attendance');
    }

    private function createIfMissing(string $tableName, callable $callback): void
    {
        if (! Schema::hasTable($tableName)) {
            Schema::create($tableName, $callback);
        }
    }
};
