<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->string('avatar')->nullable()->after('password');
            $table->foreignId('department_id')->nullable()->after('avatar')->constrained()->nullOnDelete();
            $table->string('employee_number')->nullable()->after('department_id');
            $table->string('phone')->nullable()->after('employee_number');
            $table->string('location')->nullable()->after('phone');
            $table->boolean('is_active')->default(true)->after('location');
            $table->timestamp('last_login_at')->nullable()->after('is_active');
        });
    }

    public function down(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->dropForeign(['department_id']);
            $table->dropColumn([
                'avatar',
                'department_id',
                'employee_number',
                'phone',
                'location',
                'is_active',
                'last_login_at',
            ]);
        });
    }
};
