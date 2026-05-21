<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::table('beritas', function (Blueprint $table) {
            $table->dropUnique(['link']);
        });

        DB::statement('ALTER TABLE `beritas` MODIFY `link` TEXT NOT NULL');
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        DB::statement('ALTER TABLE `beritas` MODIFY `link` VARCHAR(255) NOT NULL');

        Schema::table('beritas', function (Blueprint $table) {
            $table->unique('link');
        });
    }
};
