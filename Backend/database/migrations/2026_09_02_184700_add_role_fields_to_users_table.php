<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    
  public function up()
{
    Schema::table('users', function (Blueprint $table) {
        $table->foreignId('center_id')->nullable()->after('university_id')
              ->constrained('centers')->nullOnDelete();
        $table->boolean('must_change_password')->default(false)->after('password');
    });
}

public function down()
{
    Schema::table('users', function (Blueprint $table) {
        $table->dropForeign(['center_id']);
        $table->dropColumn(['center_id', 'must_change_password']);
    });
}
};
