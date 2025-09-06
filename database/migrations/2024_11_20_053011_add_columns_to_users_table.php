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
            $table->renameColumn('name', 'first_name');
            $table->string('last_name')->after('first_name');
            $table->foreignUuid('department_id')
                ->after('last_name')
                ->nullable()
                ->nullOnDelete();
            $table->enum('status', ['accept', 'denied', 'invited', 'request', 'expired', 'sso-login'])->default('invited')->after('department_id');
            $table->string('phone_number')->nullable()->after('status');
            $table->string('company')->nullable()->after('phone_number');
            $table->string('affiliation')->nullable()->after('company');
            $table->string('position')->nullable()->after('affiliation');
            $table->text('download_permission')->nullable()->after('position');
            $table->string('invite_token')->nullable()->after('download_permission');
            $table->dateTime('deleted_at')->nullable()->after('updated_at');
            $table->string('password')->nullable()->change();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        // Schema::table('users', function (Blueprint $table) {
            // $table->dropColumn('last_name');
            // $table->dropColumn('department_id');
            // $table->dropColumn('status');
            // $table->dropColumn('phone_number');
            // $table->dropColumn('company');
            // $table->dropColumn('affiliation');
            // $table->dropColumn('position');
            // $table->dropColumn('download_permission');
            // $table->dropColumn('invite_token');
            // $table->dropColumn('deleted_at');
            // $table->renameColumn('first_name', 'name');
            // $table->string('password')->nullable(false)->change();
        // });
    }
};