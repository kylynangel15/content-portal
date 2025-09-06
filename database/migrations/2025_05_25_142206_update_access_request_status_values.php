<?php

use App\Features\Users\Enums\UserStatus;
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        // Update access_requests table
        // First modify the enum column to include both old and new values
        Schema::table('access_requests', function (Blueprint $table) {
            $table->enum('status', ['pending', 'accept', 'denied', 'approved', 'rejected'])->default('pending')->change();
        });

        // Then update existing data
        DB::table('access_requests')
            ->where('status', 'accept')
            ->update(['status' => 'approved']);

        DB::table('access_requests')
            ->where('status', 'denied')
            ->update(['status' => 'rejected']);

        // Finally modify the enum column to only include new values
        Schema::table('access_requests', function (Blueprint $table) {
            $table->enum('status', ['pending', 'approved', 'rejected'])->default('pending')->change();
        });

        Schema::table('users', function (Blueprint $table) {
            $table->enum('status', ['accept', 'denied', 'approved', 'rejected', 'invited', 'request', 'requested', 'expired', 'sso-login', 'invite-not-sent'])->default('invited')->change();
        });

        // Then update existing data
        DB::table('users')
            ->where('status', 'accept')
            ->update(['status' => 'approved']);

        DB::table('users')
            ->where('status', 'denied')
            ->update(['status' => 'rejected']);

        DB::table('users')
            ->where('status', 'request')
            ->update(['status' => 'requested']);

        // Finally modify the enum column to only include new values
        Schema::table('users', function (Blueprint $table) {
            $table->enum('status', UserStatus::values())->default('invited')->change();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        // Revert access_requests table
        // First update existing data back
        DB::table('access_requests')
            ->where('status', 'approved')
            ->update(['status' => 'accept']);
            
        DB::table('access_requests')
            ->where('status', 'rejected')
            ->update(['status' => 'denied']);

        // Then modify the enum column back
        Schema::table('access_requests', function (Blueprint $table) {
            $table->enum('status', ['pending', 'accept', 'denied'])->default('pending')->change();
        });

        // Revert users table
        // First update existing data back
        DB::table('users')
            ->where('status', 'approved')
            ->update(['status' => 'accept']);

        DB::table('users')
            ->where('status', 'rejected')
            ->update(['status' => 'denied']);

        DB::table('users')
            ->where('status', 'requested')
            ->update(['status' => 'request']);

        // Then modify the enum column back
        Schema::table('users', function (Blueprint $table) {
            $table->enum('status', ['accept', 'denied', 'invited', 'request', 'expired', 'sso-login'])->default('invited')->change();
        });
    }
};
