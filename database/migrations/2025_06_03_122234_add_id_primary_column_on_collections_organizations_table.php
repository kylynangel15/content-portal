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
        Schema::table('collections_organizations', function (Blueprint $table) {
            // Drop foreign key constraints first (use actual constraint names or use DB::statement)
            $table->dropForeign(['collection_id']);
            $table->dropForeign(['organization_id']);
        });

        Schema::table('collections_organizations', function (Blueprint $table) {
            $table->dropPrimary(); // Drops composite primary key
        });

        Schema::table('collections_organizations', function (Blueprint $table) {
            $table->id(); // Adds auto-incrementing 'id' as new primary key
        });

        Schema::table('collections_organizations', function (Blueprint $table) {
            // Re-add foreign keys
            $table->foreign('collection_id')->references('id')->on('collections')->onDelete('cascade');
            $table->foreign('organization_id')->references('id')->on('organizations')->onDelete('cascade');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        if (! Schema::hasColumn('collections_organizations', 'id')) {
            return;
        }

        Schema::table('collections_organizations', function (Blueprint $table) {
            $table->dropForeign(['collection_id']);
            $table->dropForeign(['organization_id']);
        });

        Schema::table('collections_organizations', function (Blueprint $table) {
            $table->dropColumn('id');
            $table->primary(['collection_id', 'organization_id']);
        });

        Schema::table('collections_organizations', function (Blueprint $table) {
            $table->foreign('collection_id')->references('id')->on('collections')->onDelete('cascade');
            $table->foreign('organization_id')->references('id')->on('organizations')->onDelete('cascade');
        });
    }
};
