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
        Schema::table('rendition_pages', function (Blueprint $table) {
            // Add a fulltext index to content_value for better search performance
            $table->fullText('content_value');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('rendition_pages', function (Blueprint $table) {
            // Drop the fulltext index
            $table->dropFullText('rendition_pages_content_value_fulltext');
        });
    }
};
