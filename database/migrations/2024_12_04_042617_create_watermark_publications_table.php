<?php

use App\Features\Publications\Models\Publication;
use App\Features\Watermarks\Models\Watermark;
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
        Schema::create('watermarks_publications', function (Blueprint $table) {
            $table->id();
            $table->foreignUuid('watermark_id')
                ->references('id')
                ->on('watermarks')
                ->onDelete('cascade');
            $table->foreignUuid('publication_id')
                ->references('id')
                ->on('publications')
                ->onDelete('cascade');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('watermarks_publications');
    }
};
