<?php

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
        Schema::create('associated_publications', function (Blueprint $table) {
            $table->id();
            $table->foreignUuid('publication_id')
                ->references('id')
                ->on('publications')
                ->onDelete('cascade');
            $table->foreignUuid('associated_id')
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
        Schema::dropIfExists('associated_publications');
    }
};
