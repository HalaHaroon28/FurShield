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
        Schema::table('pets', function (Blueprint $table) {
            if (!Schema::hasColumn('pets', 'health_status')) {
                $table->string('health_status')->default('healthy')->after('species');
            }
            if (!Schema::hasColumn('pets', 'adoption_status')) {
                $table->string('adoption_status')->default('available')->after('health_status');
            }
            if (!Schema::hasColumn('pets', 'description')) {
                $table->text('description')->nullable()->after('adoption_status');
            }
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('pets', function (Blueprint $table) {
            if (Schema::hasColumn('pets', 'health_status')) {
                $table->dropColumn('health_status');
            }
            if (Schema::hasColumn('pets', 'adoption_status')) {
                $table->dropColumn('adoption_status');
            }
            if (Schema::hasColumn('pets', 'description')) {
                $table->dropColumn('description');
            }
        });
    }
};
