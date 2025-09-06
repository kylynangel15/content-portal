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
            $table->string('code')->nullable()->change();
            $table->string('value')->nullable()->change();
        });

        Schema::table('watermarks', function (Blueprint $table) {
            $table->enum('type', ['text', 'image'])->default('text')->after('value');
            $table->string('image_path')->nullable()->after('type');
            $table->integer('font_size')->default(72)->after('image_path');
            $table->string('color')->default('#ff00004d')->after('font_size');
            $table->float('opacity', 3, 2)->default(1.00)->after('color');
            $table->integer('rotate')->default(-45)->after('opacity');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('watermarks', function (Blueprint $table) {
            $table->dropColumn([
                'type',
                'image_path',
                'font_size',
                'color',
                'opacity',
                'rotate'
            ]);
        });
    }
};
