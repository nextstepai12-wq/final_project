<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        // الجدول غير موجود (بيئة جديدة): أنشئه بالبنية الكاملة
        if (! Schema::hasTable('center_support_messages')) {
            Schema::create('center_support_messages', function (Blueprint $table) {
                $table->id();
                $table->unsignedBigInteger('ticket_id');
                $table->unsignedBigInteger('sender_id')->nullable();
                $table->string('sender_type');
                $table->text('body');
                $table->string('attachment_path')->nullable();
                $table->unsignedBigInteger('center_id')->nullable()->index();
                $table->boolean('is_internal')->default(false);
                $table->timestamps();
            });

            return;
        }

        // الجدول موجود: أضف فقط الأعمدة الناقصة
        Schema::table('center_support_messages', function (Blueprint $table) {
            if (! Schema::hasColumn('center_support_messages', 'center_id')) {
                $table->unsignedBigInteger('center_id')->nullable()->index();
            }

            if (! Schema::hasColumn('center_support_messages', 'is_internal')) {
                $table->boolean('is_internal')->default(false);
            }
        });
    }

    public function down(): void
    {
        if (Schema::hasTable('center_support_messages')) {
            Schema::table('center_support_messages', function (Blueprint $table) {
                if (Schema::hasColumn('center_support_messages', 'is_internal')) {
                    $table->dropColumn('is_internal');
                }
                if (Schema::hasColumn('center_support_messages', 'center_id')) {
                    $table->dropColumn('center_id');
                }
            });
        }
    }
};
