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
        if (! Schema::hasColumn('rendition_pages', 'original_content')) {
            Schema::table('rendition_pages', function (Blueprint $table) {
                $table->json('original_content')->nullable();
                $table->boolean('has_toc')->nullable();
                $table->boolean('has_html_cleaned')->nullable();
            });
        }
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        if (Schema::hasColumn('rendition_pages', 'original_content')) {
            Schema::table('rendition_pages', function (Blueprint $table) {
                $table->dropColumn('original_content');
                $table->dropColumn('has_toc');
                $table->dropColumn('has_html_cleaned');
            });
        }
    }
};
