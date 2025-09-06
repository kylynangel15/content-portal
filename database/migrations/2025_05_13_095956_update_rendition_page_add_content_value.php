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
        if (! Schema::hasColumn('rendition_pages', 'content_value')) {
            Schema::table('rendition_pages', function (Blueprint $table) {
                $table->longText('content_value')->nullable();
            });
        }
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        if (Schema::hasColumn('rendition_pages', 'content_value')) {
            Schema::table('rendition_pages', function (Blueprint $table) {
                $table->dropColumn('content_value');
            });
        }
    }
};
