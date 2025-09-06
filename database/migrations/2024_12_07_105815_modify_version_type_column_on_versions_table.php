<?php

use App\Features\Versions\Enums\VersionTypeEnum;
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
        if (! Schema::hasTable('versions')) return;
        if (! Schema::hasColumn('versions', 'version_type')) return;

        Schema::table('versions', function (Blueprint $table) {
            $table->renameColumn('version_type', 'type');
        });

        Schema::table('versions', function (Blueprint $table) {
            $table->enum('type', VersionTypeEnum::values())->change();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        // 
    }
};
