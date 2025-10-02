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
            if (!Schema::hasColumn('takwim', 'bil')) {
                $table->string('bil')->nullable()->after('id');
            }
            if (!Schema::hasColumn('takwim', 'tarikh')) {
                $table->string('tarikh')->nullable()->after('bil');
            }
            if (!Schema::hasColumn('takwim', 'promosi')) {
                $table->text('promosi')->nullable()->after('tarikh');
            }
            if (!Schema::hasColumn('takwim', 'anjuran')) {
                $table->string('anjuran')->nullable()->after('promosi');
            }
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('takwim', function (Blueprint $table) {
            if (Schema::hasColumn('takwim', 'anjuran')) {
                $table->dropColumn('anjuran');
            }
            if (Schema::hasColumn('takwim', 'promosi')) {
                $table->dropColumn('promosi');
            }
            if (Schema::hasColumn('takwim', 'tarikh')) {
                $table->dropColumn('tarikh');
            }
            if (Schema::hasColumn('takwim', 'bil')) {
                $table->dropColumn('bil');
            }
        });
    }
};
