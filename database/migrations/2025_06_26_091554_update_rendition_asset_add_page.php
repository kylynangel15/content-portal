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
        if (! Schema::hasColumn('rendition_assets', 'page_no')) {
            Schema::table('rendition_assets', function (Blueprint $table) {
                $table->integer('page_no')->nullable();
            });
        }
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        if (Schema::hasColumn('rendition_assets', 'page_no')) {
            Schema::table('rendition_assets', function (Blueprint $table) {
                $table->dropColumn('page_no');
            });
        }
    }
};
