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
        Schema::dropIfExists('watermarks_publications');

        Schema::create('watermarkables', function (Blueprint $table) {
            $table->id();
            $table->uuid('watermark_id');
            $table->foreign('watermark_id')
                ->references('id')
                ->on('watermarks')
                ->onDelete('cascade');
            $table->uuidMorphs('watermarkable');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('watermarkables');
    }
};
