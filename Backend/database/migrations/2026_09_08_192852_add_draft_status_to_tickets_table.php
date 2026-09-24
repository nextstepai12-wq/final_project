<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    public function up(): void
    {
        DB::statement("
            ALTER TABLE tickets
            DROP CONSTRAINT IF EXISTS tickets_status_check
        ");

        DB::statement("
            ALTER TABLE tickets
            ADD CONSTRAINT tickets_status_check
            CHECK (status IN ('draft', 'open', 'in-progress', 'closed'))
        ");
    }

    public function down(): void
    {
        DB::statement("
            ALTER TABLE tickets
            DROP CONSTRAINT IF EXISTS tickets_status_check
        ");

        DB::statement("
            ALTER TABLE tickets
            ADD CONSTRAINT tickets_status_check
            CHECK (status IN ('open', 'in-progress', 'closed'))
        ");
    }
};

