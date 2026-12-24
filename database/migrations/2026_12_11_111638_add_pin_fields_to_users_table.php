<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
  {
    Schema::table('users', function (Blueprint $table) {
        $table->string('pin_code', 64)->nullable();
        $table->timestamp('pin_expires_at')->nullable();
        $table->timestamp('phone_verified_at')->nullable();
    });
  }

   public function down(): void
  {
    Schema::table('users', function (Blueprint $table) {
        $table->dropColumn(['pin_code', 'pin_expires_at', 'phone_verified_at']);
    });
  }
};
