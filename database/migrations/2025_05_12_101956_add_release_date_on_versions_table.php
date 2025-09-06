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
        Schema::table('versions', function (Blueprint $table) {
            $table->date('release_date')->after('version_meta')->nullable();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        if (! Schema::hasTable('versions')) {
            return;
        }

        if (Schema::hasColumn('versions', 'release_date')) {
            Schema::table('versions', function (Blueprint $table) {
                $table->dropColumn('release_date');
            });
        }
    }
};
