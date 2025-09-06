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
        Schema::table('organizations', function (Blueprint $table) {
            $table->string('slug')->after('name')->nullable();
            $table->index('slug');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        if (! Schema::hasTable('organizations')) {
            return;
        }

        if (! Schema::hasColumn('organizations', 'slug')) {
            return;
        }

        Schema::table('organizations', function (Blueprint $table) {
            $table->dropColumn('slug');
        });
    }
};
