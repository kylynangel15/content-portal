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
        if (! Schema::hasColumn('rendition_pages', 'unit')) {
            Schema::table('rendition_pages', function (Blueprint $table) {
                $table->string('unit')->nullable();
                $table->integer('height')->nullable();
                $table->integer('width')->nullable();
            });
        }
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        if (Schema::hasColumn('rendition_pages', 'unit')) {
            Schema::table('rendition_pages', function (Blueprint $table) {
                $table->dropColumn('unit');
                $table->dropColumn('height');
                $table->dropColumn('width');
            });
        }
    }
};
