<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->foreignId('company_id')->nullable()->constrained()->after('id');
            $table->string('phone')->nullable()->after('email');
            $table->boolean('is_active')->default(true)->after('phone');
            $table->string('timezone')->default('Asia/Dhaka')->after('is_active');
            $table->string('locale')->default('bn')->after('timezone');
            $table->ipAddress('last_login_ip')->nullable()->after('locale');
            $table->string('last_login_device')->nullable()->after('last_login_ip');
            $table->timestamp('last_login_at')->nullable()->after('last_login_device');
        });
    }

    public function down(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->dropColumn([
                'company_id', 'phone', 'is_active', 'timezone',
                'locale', 'last_login_ip', 'last_login_device', 'last_login_at'
            ]);
        });
    }
};
