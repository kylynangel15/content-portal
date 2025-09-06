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
        if (! Schema::hasColumn('versions', 'is_supersede')) {
            Schema::table('versions', function (Blueprint $table) {
                $table->boolean('is_supersede')->default(0);
            });
        }

         if (! Schema::hasColumn('watermarks', 'is_default')) {
            Schema::table('watermarks', function (Blueprint $table) {
                $table->boolean('is_default')->default(0);
            });
        }
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        if (Schema::hasColumn('versions', 'is_supersede')) {
            Schema::table('versions', function (Blueprint $table) {
                $table->dropColumn('is_supersede');
            });
        }

        if (Schema::hasColumn('watermarks', 'is_default')) {
            Schema::table('watermarks', function (Blueprint $table) {
                $table->dropColumn('is_default');
            });
        }
    }
};
