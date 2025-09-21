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
        Schema::table('employees', function (Blueprint $table) {
            if (!Schema::hasColumn('employees', 'entry_time')) {
                $table->time('entry_time')->nullable();
            }
            if (!Schema::hasColumn('employees', 'exit_time')) {
                $table->time('exit_time')->nullable();
            }
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('employees', function (Blueprint $table) {
            if (Schema::hasColumn('employees', 'entry_time')) {
                $table->dropColumn('entry_time');
            }
            if (Schema::hasColumn('employees', 'exit_time')) {
                $table->dropColumn('exit_time');
            }
        });
    }
};
