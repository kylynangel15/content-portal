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
        Schema::create('tocs', function (Blueprint $table) {
            $table->uuid('id')->primary();
            $table->uuid('rendition_id')->nullable();
            $table->foreign('rendition_id')->references('id')->on('renditions')->onDelete('cascade');
            
            $table->string('name');
            $table->uuid('parent_id')->nullable();
            $table->foreign('parent_id')->references('id')->on('tocs')->onDelete('cascade');
            $table->string('page_no')->nullable();
            $table->integer('order')->nullable();
            $table->longText('description')->nullable();
            $table->timestamps();
            $table->softDeletes();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('tocs');
    }
};
