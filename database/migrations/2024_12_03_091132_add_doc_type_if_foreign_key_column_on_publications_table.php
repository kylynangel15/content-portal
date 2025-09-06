<?php

use App\Features\DocTypes\Models\DocType;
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
        Schema::table('publications', function (Blueprint $table) {
            $table->foreignUuid('doc_type_id')
                ->after('doc_type')
                ->nullable()
                ->references('id')
                ->on('doc_types')
                ->nullOnDelete();
        });

        Schema::table('publications', function (Blueprint $table) {
            $table->dropColumn('doc_type');
        });

    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
    }
};
