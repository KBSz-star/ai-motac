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
        Schema::table('takwim', function (Blueprint $table) {
            if (!Schema::hasColumn('takwim', 'embedding')) {
                $table->json('embedding')->nullable()->after('anjuran');
            }
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('takwim', function (Blueprint $table) {
            if (Schema::hasColumn('takwim', 'embedding')) {
                $table->dropColumn('embedding');
            }
        });
    }
};
