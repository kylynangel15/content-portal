<?php

use App\Features\Publications\Enums\PublicationStatusEnum;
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
            $table->enum('status_after_parsing', [
                PublicationStatusEnum::Draft->value,
                PublicationStatusEnum::Published->value,
            ])->after('status')->default(PublicationStatusEnum::Draft->value);
            $table->enum('status', PublicationStatusEnum::values())
                ->default(PublicationStatusEnum::Processing->value)
                ->change();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('publications', function (Blueprint $table) {
            $table->dropColumn('status_after_parsing');
        });

        if (Schema::hasColumn('publications', 'status')) {
            Schema::table('publications', function (Blueprint $table) {
                $table->dropColumn('status');
            });
        }
    }
};
