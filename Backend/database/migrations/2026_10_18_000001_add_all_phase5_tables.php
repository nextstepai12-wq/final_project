<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * إضافة الحقول والجدول الكامل الخاص بمرحلة Phase 5 لتوسيع بيانات المركز.
     *
     * الملاحظات:
     * - تعمل هذه الهجرة على SQLite و PostgreSQL مع التحقق من وجود الأعمدة والجداول.
     * - لا تُحذف أي بيانات موجودة، بل تُضيف فقط ما يحتاجه النظام.
     */
    public function up(): void
    {
        Schema::table('centers', function (Blueprint $table): void {
            if (! Schema::hasColumn('centers', 'name_en')) {
                $table->string('name_en')->nullable()->after('name');
            }
            if (! Schema::hasColumn('centers', 'commercial_registration')) {
                $table->string('commercial_registration')->nullable()->after('website');
            }
            if (! Schema::hasColumn('centers', 'vat_number')) {
                $table->string('vat_number')->nullable()->after('commercial_registration');
            }
            if (! Schema::hasColumn('centers', 'logo_path')) {
                $table->string('logo_path')->nullable()->after('vat_number');
            }
            if (! Schema::hasColumn('centers', 'cover_image_path')) {
                $table->string('cover_image_path')->nullable()->after('logo_path');
            }
            if (! Schema::hasColumn('centers', 'email')) {
                $table->string('email')->nullable()->after('cover_image_path');
            }
            if (! Schema::hasColumn('centers', 'whatsapp')) {
                $table->string('whatsapp')->nullable()->after('email');
            }
            if (! Schema::hasColumn('centers', 'country')) {
                $table->string('country')->nullable()->after('whatsapp');
            }
            if (! Schema::hasColumn('centers', 'social_twitter')) {
                $table->string('social_twitter')->nullable()->after('country');
            }
            if (! Schema::hasColumn('centers', 'social_linkedin')) {
                $table->string('social_linkedin')->nullable()->after('social_twitter');
            }
            if (! Schema::hasColumn('centers', 'social_youtube')) {
                $table->string('social_youtube')->nullable()->after('social_linkedin');
            }
            if (! Schema::hasColumn('centers', 'social_instagram')) {
                $table->string('social_instagram')->nullable()->after('social_youtube');
            }
            if (! Schema::hasColumn('centers', 'tvtc_license_number')) {
                $table->string('tvtc_license_number')->nullable()->after('social_instagram');
            }
            if (! Schema::hasColumn('centers', 'zatca_tax_number')) {
                $table->string('zatca_tax_number')->nullable()->after('tvtc_license_number');
            }
        });

        Schema::table('center_students', function (Blueprint $table): void {
            if (! Schema::hasColumn('center_students', 'progress_percentage')) {
                $table->unsignedTinyInteger('progress_percentage')->nullable()->after('status');
            }
            if (! Schema::hasColumn('center_students', 'final_score')) {
                $table->decimal('final_score', 5, 2)->nullable()->after('progress_percentage');
            }
            if (! Schema::hasColumn('center_students', 'program_name')) {
                $table->string('program_name')->nullable()->after('final_score');
            }
        });

        Schema::table('center_reviews', function (Blueprint $table): void {
            if (! Schema::hasColumn('center_reviews', 'reviewer_name')) {
                $table->string('reviewer_name')->nullable()->after('comment');
            }
            if (! Schema::hasColumn('center_reviews', 'reviewer_email')) {
                $table->string('reviewer_email')->nullable()->after('reviewer_name');
            }
        });

        $this->createIfMissing('center_members', function (Blueprint $table): void {
            $table->id();
            $table->foreignId('center_id')->constrained('centers')->cascadeOnDelete();
            $table->foreignId('user_id')->nullable()->constrained('users')->nullOnDelete();
            $table->string('name');
            $table->string('email')->nullable();
            $table->string('role')->default('member');
            $table->string('status')->default('active');
            $table->timestamps();
            $table->index(['center_id', 'status']);
        });

        $this->createIfMissing('center_instructors', function (Blueprint $table): void {
            $table->id();
            $table->foreignId('center_id')->constrained('centers')->cascadeOnDelete();
            $table->foreignId('user_id')->nullable()->constrained('users')->nullOnDelete();
            $table->string('name');
            $table->string('email')->nullable();
            $table->string('phone')->nullable();
            $table->string('specialty')->nullable();
            $table->string('status')->default('active');
            $table->timestamps();
            $table->index(['center_id', 'status']);
        });

        $this->createIfMissing('center_course_instructor', function (Blueprint $table): void {
            $table->id();
            $table->foreignId('center_course_id')->constrained('center_courses')->cascadeOnDelete();
            $table->foreignId('center_instructor_id')->constrained('center_instructors')->cascadeOnDelete();
            $table->timestamps();
            $table->unique(['center_course_id', 'center_instructor_id'], 'center_course_instructor_unique');
        });

        $this->createIfMissing('center_certificate_templates', function (Blueprint $table): void {
            $table->id();
            $table->foreignId('center_id')->constrained('centers')->cascadeOnDelete();
            $table->string('name');
            $table->string('subject')->nullable();
            $table->longText('html_template')->nullable();
            $table->boolean('is_default')->default(false);
            $table->timestamps();
            $table->index(['center_id', 'is_default']);
        });

        $this->createIfMissing('center_certificate_seals', function (Blueprint $table): void {
            $table->id();
            $table->foreignId('center_id')->constrained('centers')->cascadeOnDelete();
            $table->string('name');
            $table->string('icon_path')->nullable();
            $table->timestamps();
            $table->index(['center_id', 'name']);
        });

        Schema::table('center_certificates', function (Blueprint $table): void {
            if (! Schema::hasColumn('center_certificates', 'template_id')) {
                $table->foreignId('template_id')->nullable()->constrained('center_certificate_templates')->nullOnDelete();
            }
            if (! Schema::hasColumn('center_certificates', 'seal_id')) {
                $table->foreignId('seal_id')->nullable()->constrained('center_certificate_seals')->nullOnDelete();
            }
        });

        $this->createIfMissing('center_plans', function (Blueprint $table): void {
            $table->id();
            $table->foreignId('center_id')->constrained('centers')->cascadeOnDelete();
            $table->string('name');
            $table->decimal('price', 12, 2)->default(0);
            $table->string('billing_cycle')->default('monthly');
            $table->json('features')->nullable();
            $table->boolean('is_active')->default(true);
            $table->timestamps();
            $table->index(['center_id', 'is_active']);
        });

        $this->createIfMissing('center_subscriptions', function (Blueprint $table): void {
            $table->id();
            $table->foreignId('center_id')->constrained('centers')->cascadeOnDelete();
            $table->foreignId('plan_id')->constrained('center_plans')->cascadeOnDelete();
            $table->string('status')->default('trial');
            $table->timestamp('current_period_start')->nullable();
            $table->timestamp('current_period_end')->nullable();
            $table->decimal('price', 12, 2)->default(0);
            $table->timestamp('trial_ends_at')->nullable();
            $table->timestamps();
            $table->index(['center_id', 'status']);
        });

        $this->createIfMissing('center_api_keys', function (Blueprint $table): void {
            $table->id();
            $table->foreignId('center_id')->constrained('centers')->cascadeOnDelete();
            $table->string('name');
            $table->string('key_hash');
            $table->timestamp('last_used_at')->nullable();
            $table->timestamps();
            $table->index(['center_id', 'name']);
        });

        $this->createIfMissing('two_factor_secrets', function (Blueprint $table): void {
            $table->id();
            $table->foreignId('center_id')->nullable()->constrained('centers')->nullOnDelete();
            $table->foreignId('user_id')->nullable()->constrained('users')->nullOnDelete();
            $table->string('secret');
            $table->timestamp('enabled_at')->nullable();
            $table->timestamps();
            $table->index(['center_id', 'user_id']);
        });

        $this->createIfMissing('center_promotion_analytics', function (Blueprint $table): void {
            $table->id();
            $table->foreignId('center_id')->constrained('centers')->cascadeOnDelete();
            $table->unsignedBigInteger('promotion_id')->nullable();
            $table->string('metric_key');
            $table->decimal('metric_value', 12, 2)->default(0);
            $table->timestamps();
            $table->index(['center_id', 'metric_key']);
        });
    }

    /**
     * إزالة الحقول والجداول المضافة في هذه الهجرة عند التراجع.
     */
    public function down(): void
    {
        Schema::dropIfExists('center_promotion_analytics');
        Schema::dropIfExists('two_factor_secrets');
        Schema::dropIfExists('center_api_keys');
        Schema::dropIfExists('center_subscriptions');
        Schema::dropIfExists('center_plans');

        Schema::table('center_certificates', function (Blueprint $table): void {
            if (Schema::hasColumn('center_certificates', 'seal_id')) {
                $table->dropColumn('seal_id');
            }
            if (Schema::hasColumn('center_certificates', 'template_id')) {
                $table->dropColumn('template_id');
            }
        });

        Schema::dropIfExists('center_certificate_seals');
        Schema::dropIfExists('center_certificate_templates');
        Schema::dropIfExists('center_course_instructor');
        Schema::dropIfExists('center_instructors');
        Schema::dropIfExists('center_members');

        Schema::table('center_reviews', function (Blueprint $table): void {
            if (Schema::hasColumn('center_reviews', 'reviewer_email')) {
                $table->dropColumn('reviewer_email');
            }
            if (Schema::hasColumn('center_reviews', 'reviewer_name')) {
                $table->dropColumn('reviewer_name');
            }
        });

        Schema::table('center_students', function (Blueprint $table): void {
            if (Schema::hasColumn('center_students', 'program_name')) {
                $table->dropColumn('program_name');
            }
            if (Schema::hasColumn('center_students', 'final_score')) {
                $table->dropColumn('final_score');
            }
            if (Schema::hasColumn('center_students', 'progress_percentage')) {
                $table->dropColumn('progress_percentage');
            }
        });

        Schema::table('centers', function (Blueprint $table): void {
            foreach (['zatca_tax_number', 'tvtc_license_number', 'social_instagram', 'social_youtube', 'social_linkedin', 'social_twitter', 'country', 'whatsapp', 'email', 'cover_image_path', 'logo_path', 'vat_number', 'commercial_registration', 'name_en'] as $column) {
                if (Schema::hasColumn('centers', $column)) {
                    $table->dropColumn($column);
                }
            }
        });
    }

    /**
     * إنشاء جدول إذا لم يكن موجوداً.
     */
    private function createIfMissing(string $tableName, callable $callback): void
    {
        if (! Schema::hasTable($tableName)) {
            Schema::create($tableName, $callback);
        }
    }
};
