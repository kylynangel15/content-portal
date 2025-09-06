<?php

use App\Features\Collections\Models\Collection;
use App\Features\Publications\Models\Publication;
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
        Schema::create('collections_publications', function (Blueprint $table) {
            $table->id();
            $table->foreignUuid('collection_id')
                ->references('id')
                ->on('collections')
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
        Schema::dropIfExists('collections_publications');
    }
};
