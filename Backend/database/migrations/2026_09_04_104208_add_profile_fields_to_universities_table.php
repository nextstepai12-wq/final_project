<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('universities', function (Blueprint $table) {
            $table->string('phone')->nullable()->after('website_url');
            $table->string('email')->nullable()->after('phone');

            $table->dropColumn('contact_info');
        });
    }

    public function down(): void
    {
        Schema::table('universities', function (Blueprint $table) {
            $table->text('contact_info')->nullable()->after('website_url');

            $table->dropColumn('phone');
            $table->dropColumn('email');
        });
    }
};
