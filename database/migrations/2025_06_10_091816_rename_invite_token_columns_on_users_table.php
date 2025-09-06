<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->renameColumn('invite_token', 'account_setup_token');
            $table->renameColumn('invite_token_expiration', 'account_setup_token_expires_at');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        if (Schema::hasColumn('users', 'account_setup_token')) {
            Schema::table('users', function (Blueprint $table) {
                $table->dropColumn('account_setup_token');
            });
        }

        if (Schema::hasColumn('users', 'account_setup_token_expires_at')) {
            Schema::table('users', function (Blueprint $table) {
                $table->dropColumn('account_setup_token_expires_at');
            });
        }
    }
};
