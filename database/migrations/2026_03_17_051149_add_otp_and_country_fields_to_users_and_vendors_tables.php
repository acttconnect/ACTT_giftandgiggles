<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        // USERS TABLE
        Schema::table('users', function (Blueprint $table) {

            // OTP fields
            $table->string('otp')->nullable()->after('password');
            $table->timestamp('otp_expires_at')->nullable()->after('otp');

        });

        // VENDORS TABLE
        Schema::table('vendors', function (Blueprint $table) {

            // Country (agar missing hai)
            $table->string('country')->nullable()->after('phone');

            // OTP fields
            $table->string('otp')->nullable()->after('password');
            $table->timestamp('otp_expires_at')->nullable()->after('otp');

        });
    }

    public function down(): void
    {
        // USERS TABLE
        Schema::table('users', function (Blueprint $table) {

            $table->dropColumn(['otp', 'otp_expires_at']);

        });

        // VENDORS TABLE
        Schema::table('vendors', function (Blueprint $table) {

            $table->dropColumn(['country', 'otp', 'otp_expires_at']);

        });
    }
};