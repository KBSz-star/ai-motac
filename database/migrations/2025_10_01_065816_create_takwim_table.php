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
        Schema::create('takwim', function (Blueprint $table) {
            $table->id();
            $table->string('bil')->nullable();
            $table->string('tarikh')->nullable();
            $table->text('promosi')->nullable();
            $table->string('anjuran')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('takwim');
    }
};
