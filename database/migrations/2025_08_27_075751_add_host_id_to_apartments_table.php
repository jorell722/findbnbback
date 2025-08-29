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
        Schema::table('apartments', function (Blueprint $table) {
            $table->foreignId('host_id')
                ->nullable()                // allow it to remain blank
                ->after('id')               // put it after id column
                ->constrained('hosts')      // references id on hosts table
                ->nullOnDelete();           // set to null if host is deleted
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('apartments', function (Blueprint $table) {
            $table->dropForeign(['host_id']);  // drop the foreign key first
            $table->dropColumn('host_id');     // then drop the column
        });
    }
};
