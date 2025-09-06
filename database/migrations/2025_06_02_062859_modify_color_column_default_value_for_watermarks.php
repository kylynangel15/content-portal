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
        Schema::table('watermarks', function (Blueprint $table) {
            $table->string('color')->default('#ff0000')->change();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        if (! Schema::hasTable('watermarks') || ! Schema::hasColumn('watermarks', 'color')) {
            return;
        }

        Schema::table('watermarks', function (Blueprint $table) {
            $table->dropColumn('color');
        });
    }
};
