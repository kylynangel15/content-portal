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
            $table->string('name')->after('id')->nullable();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        if (! Schema::hasTable('watermarks') || ! Schema::hasColumn('watermarks', 'name')) {
            return;
        }

        Schema::table('watermarks', function (Blueprint $table) {
            $table->dropColumn('name');
        });
    }
};
