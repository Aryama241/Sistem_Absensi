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
        Schema::table('attendances', function (Blueprint $table) {
            $table->decimal('entry_latitude', 10, 7)->nullable()->after('entry_location');
            $table->decimal('entry_longitude', 10, 7)->nullable()->after('entry_latitude');
            $table->decimal('exit_latitude', 10, 7)->nullable()->after('exit_location');
            $table->decimal('exit_longitude', 10, 7)->nullable()->after('exit_latitude');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('attendances', function (Blueprint $table) {
            $table->dropColumn(['entry_latitude', 'entry_longitude', 'exit_latitude', 'exit_longitude']);
        });
    }
};
